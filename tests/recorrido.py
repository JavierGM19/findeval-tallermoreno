"""Recorrido desde el PC de gestión. Usa la CA y las claves de demostración locales."""
from pathlib import Path
import base64, datetime, http.cookiejar, json, os, re, ssl, urllib.error, urllib.parse, urllib.request, uuid
from html import unescape

publico='https://192.168.56.174'
personal='https://192.168.28.174'
privado=Path(os.environ['TM_PRIVADO'])
ctx=ssl.create_default_context(cafile=str(privado/'ca.crt'))
jar=http.cookiejar.CookieJar()
class SinRedireccion(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *args): return None
cliente=urllib.request.build_opener(urllib.request.ProxyHandler({}),SinRedireccion(),urllib.request.HTTPSHandler(context=ctx),urllib.request.HTTPCookieProcessor(jar))
clave=(privado/'pasarela').read_text().strip()
basic='Basic '+base64.b64encode(('personal:'+clave).encode()).decode()
def pedir(url,estado,metodo='GET',datos=None,autorizado=False,cabeceras=None):
    heads=dict(cabeceras or {})
    if autorizado: heads['Authorization']=basic
    contenido=urllib.parse.urlencode(datos).encode() if isinstance(datos,dict) else datos
    req=urllib.request.Request(url,data=contenido,headers=heads,method=metodo)
    try: respuesta=cliente.open(req,timeout=8)
    except urllib.error.HTTPError as e: respuesta=e
    with respuesta as r:
        pagina=r.read().decode('utf8',errors='replace')
        if r.status!=estado: raise AssertionError((metodo,url,r.status,estado))
        print(f'{metodo:5} {url:47} {r.status}')
        return pagina,r.headers
def token(html):
    return re.search(r'name="csrf" value="([^"]+)"',html)[1]
def admin(ruta,codigo=200,metodo='GET',datos=None):
    return pedir(personal+ruta,codigo,metodo,datos,True)[0]
def comprobar(condicion,descripcion):
    if not condicion:raise AssertionError(descripcion)
    print('OK  '+descripcion)
comprobar(pedir(publico.replace('https','http')+'/',301)[1]['Location']==publico+'/','redirección HTTPS')
html,headers=pedir(publico+'/',200)
comprobar('Pide cita' in html and all(headers.get(h) for h in ['Strict-Transport-Security','Content-Security-Policy','X-Content-Type-Options','X-Frame-Options','Referrer-Policy','Permissions-Policy']),'formulario y seis cabeceras')
pedir(publico+'/login.php',404)
pedir(publico+'/',405,'PUT')
pedir(publico+'/cita',422,'POST',{'nombre':'A'})
marca='Aula-'+uuid.uuid4().hex[:8]
datos={'nombre':marca+' & Sol','email':'taller@example.test','matricula':'1234QA','tipo':'revision','fecha':str(datetime.date.today()+datetime.timedelta(days=7))}
recibo,_=pedir(publico+'/cita',201,'POST',datos)
expediente=re.search(r'resguardo-codigo">([^<]+)<',recibo)[1]
comprobar(re.fullmatch(r'TM-[A-Z0-9]{6}',expediente) is not None,'el expediente tiene formato aleatorio, no un id consecutivo')
consulta,_=pedir(publico+'/consulta?exp='+expediente,200)
comprobar('1234QA' in consulta and 'pendiente' in consulta,'la consulta pública encuentra la cita recién creada por su expediente')
pedir(publico+'/consulta?exp=TM-9ZZZZZ',404)
pedir(publico+'/consulta?exp=no-valido',422)
sin,head=pedir(personal+'/login.php',401)
comprobar('name="password"' not in sin and head.get('WWW-Authenticate','').startswith('Basic'),'la primera barrera oculta el login PHP')
admin('/presupuesto.php',303)
login=admin('/login.php')
sid=next(c.value for c in jar if c.name=='TALLERPERSONAL')
admin('/login.php',401,'POST',{'csrf':token(login),'email':'nadie@example.test','password':'incorrecta'})
rechazo=admin('/login.php',401,'POST',{'csrf':token(login),'email':'jefe@tallermoreno.es','password':'incorrecta'})
comprobar('Credenciales incorrectas' in rechazo,'PHP rechaza la contraseña errónea de un empleado existente')
admin('/panel.php',303)
admin('/login.php',303,'POST',{'csrf':token(login),'email':'jefe@tallermoreno.es','password':(privado/'jefe').read_text().strip()})
comprobar(next(c.value for c in jar if c.name=='TALLERPERSONAL')!=sid,'identidad de sesión renovada al entrar')
panel=admin('/panel.php')
comprobar(marca+' &amp; Sol' in panel,'la cita pública aparece con el nombre escapado')
fila=next(f for f in panel.split('<tr>') if marca in f)
idc=re.search(r'<td>(\d+)</td>',fila)[1]
csrf=token(panel)
admin('/panel.php',403,'POST',{'cita_id':idc,'estado':'listo'})
admin('/panel.php',422,'POST',{'cita_id':idc,'estado':'ajeno','csrf':csrf})
admin('/panel.php',303,'POST',{'cita_id':idc,'estado':'listo','csrf':csrf})
admin('/panel.php',303,'POST',{'cita_id':idc,'estado':'listo','csrf':csrf})
comprobar('No se ha encontrado esa cita' in admin('/panel.php',404,'POST',{'cita_id':'2147483647','estado':'listo','csrf':csrf}),'el panel distingue una cita ausente de repetir el mismo estado')
admin('/panel.php',303,'POST',{'nota_id':idc,'nota':'Revisión de aula & control','csrf':csrf})
fila=next(f for f in re.findall(r'<tr>(.*?)</tr>', admin('/panel.php'), re.S) if marca in f)
comprobar('<td>listo</td>' in fila and 'Revisión de aula &amp; control' in fila,'estado y nota guardados en la cita correcta')
comprobar('PRES-2026-001' in admin('/presupuesto.php'),'descarga del presupuesto previsto')
admin('/presupuesto.php?f=desconocido.txt',404)
subida=admin('/subir.php')
def foto(nombre,tipo,data,esperado):
    limite='----Taller'+uuid.uuid4().hex
    b=(f'--{limite}\r\nContent-Disposition: form-data; name="csrf"\r\n\r\n{token(subida)}\r\n--{limite}\r\nContent-Disposition: form-data; name="foto"; filename="{nombre}"\r\nContent-Type: {tipo}\r\n\r\n').encode()+data+f'\r\n--{limite}--\r\n'.encode()
    return pedir(personal+'/subir.php',esperado,'POST',b,True,{'Content-Type':'multipart/form-data; boundary='+limite})[0]
foto('nota.txt','text/plain',b'nota de aula',422)
import struct,zlib
def chunk(tipo,data):return struct.pack('>I',len(data))+tipo+data+struct.pack('>I',zlib.crc32(tipo+data)&0xffffffff)
png=b'\x89PNG\r\n\x1a\n'+chunk(b'IHDR',struct.pack('>IIBBBBB',1,1,8,2,0,0,0))+chunk(b'IDAT',zlib.compress(b'\x00\x00\x80\x40'))+chunk(b'IEND',b'')
comprobar('Foto guardada' in foto('coche.png','image/png',png,201),'PNG aceptado y guardado confirmado por el servidor')
comprobar('Panel y base de datos disponibles.' in admin('/info.php'),'estado de soporte mínimo')
admin('/salir.php',303,'POST',{'csrf':csrf})
admin('/panel.php',303)
print('Recorrido completo. Solo se han usado datos ficticios.')

