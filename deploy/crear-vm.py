"""Crea una VM Debian nueva con las mismas interfaces del laboratorio; no usa una VM existente."""
import argparse, hashlib, io, shutil, subprocess
from pathlib import Path
import pycdlib

parser=argparse.ArgumentParser(description=__doc__)
parser.add_argument('--imagen',type=Path,required=True,help='Imagen Debian 12 generic amd64 en QCOW2')
parser.add_argument('--sha512',required=True,help='Suma publicada de la descarga')
parser.add_argument('--directorio',type=Path,required=True,help='Directorio NUEVO para disco y configuración')
parser.add_argument('--clave-publica',type=Path,required=True,help='Clave SSH pública del gestor')
parser.add_argument('--red-gestion',required=True,help='Adaptador solo anfitrión con 192.168.28.1/24')
parser.add_argument('--red-publica',required=True,help='Adaptador solo anfitrión con 192.168.56.1/24')
parser.add_argument('--nombre',default='Taller Moreno - FinEval')
parser.add_argument('--vboxmanage',default=shutil.which('VBoxManage') or 'C:/Program Files/Oracle/VirtualBox/VBoxManage.exe')
args=parser.parse_args()
base=args.directorio.resolve()
vbox=args.vboxmanage
vm=args.nombre
publica=args.clave_publica.read_text().strip()
if not publica.startswith(('ssh-rsa ','ssh-ed25519 ')) or '\n' in publica:raise SystemExit('Usa una sola clave SSH pública')
with args.imagen.open('rb') as f:
    if hashlib.file_digest(f,'sha512').hexdigest()!=args.sha512.lower():raise SystemExit('La suma de la imagen no coincide')
if subprocess.run([vbox,'showvminfo',vm],capture_output=True).returncode==0:raise SystemExit('Ya existe una VM con ese nombre')
base.mkdir(parents=True,exist_ok=False)
cloud=f"""#cloud-config
hostname: taller-moreno
users:
  - name: gestor
    groups: [sudo]
    sudo: ["ALL=(ALL) NOPASSWD:ALL"]
    shell: /bin/bash
    lock_passwd: true
    ssh_authorized_keys:
      - {publica}
ssh_pwauth: false
disable_root: true
"""
network="""version: 2
ethernets:
  salida:
    match: {macaddress: '08:00:27:ad:71:01'}
    set-name: salida
    dhcp4: true
  gestion:
    match: {macaddress: '08:00:27:ad:71:02'}
    set-name: gestion
    addresses: [192.168.28.174/24]
  publica:
    match: {macaddress: '08:00:27:ad:71:03'}
    set-name: publica
    dhcp4: false
    optional: true
"""
iso=pycdlib.PyCdlib()
iso.new(vol_ident='CIDATA',joliet=3,rock_ridge='1.09')
for short,name,data in [('USER','user-data',cloud),('META','meta-data','instance-id: taller-fineval-01\nlocal-hostname: taller-moreno\n'),('NETWORK','network-config',network)]:
 b=data.encode();iso.add_fp(io.BytesIO(b),len(b),iso_path='/'+short+'.;1',rr_name=name,joliet_path='/'+name)
iso.write(str(base/'inicio.iso'));iso.close()
def v(*args):subprocess.run([vbox,*args],check=True)
v('clonemedium','disk',str(args.imagen.resolve()),str(base/'TallerMoreno.vdi'),'--format','VDI')
v('modifymedium','disk',str(base/'TallerMoreno.vdi'),'--resize','16384')
v('createvm','--name',vm,'--ostype','Debian_64','--basefolder',str(base),'--register')
v('modifyvm',vm,'--memory','2048','--cpus','2','--ioapic','on','--nic1','nat','--macaddress1','080027AD7101','--nic2','hostonly','--hostonlyadapter2',args.red_gestion,'--macaddress2','080027AD7102','--nic3','hostonly','--hostonlyadapter3',args.red_publica,'--macaddress3','080027AD7103','--boot1','disk','--boot2','none','--audio-enabled','off','--uart1','0x3F8','4','--uartmode1','file',str(base/'arranque.log'))
v('storagectl',vm,'--name','SATA','--add','sata','--controller','IntelAhci')
v('storageattach',vm,'--storagectl','SATA','--port','0','--device','0','--type','hdd','--medium',str(base/'TallerMoreno.vdi'))
v('storageattach',vm,'--storagectl','SATA','--port','1','--device','0','--type','dvddrive','--medium',str(base/'inicio.iso'))
v('startvm',vm,'--type','headless')

