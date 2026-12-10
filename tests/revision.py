"""Comprobaciones dirigidas al código del proyecto. No se envían peticiones de explotación."""
import pathlib, re, subprocess, sys
base=pathlib.Path(__file__).resolve().parents[1]
objetivo=sys.argv[1] if len(sys.argv)>1 else 'trabajo'
reglas=[
('TM-01','login.php',r'SELECT id, nombre, email FROM personal WHERE email ='),
('TM-01','panel.php',r'mysqli_query\(\$conn, "UPDATE citas'),
('TM-02','panel.php',r"echo \$fila\['observaciones'\]"),
('TM-03','login.php',r'session_id\(\$_GET'),
('TM-04','login.php',r'\bmd5\('),
('TM-04','setup.sql',r"MD5\('"),
('TM-05','presupuesto.php',r"readfile\(RUTA_PRESUPUESTOS . '/' . \$archivo"),
('TM-06','subir.php',r"\$destino = RUTA_UPLOADS .*\['name'\]"),
('TM-07','info.php',r'\bphpinfo\('),
('TM-07','db.php',r"ini_set\('display_errors', 1"),
('TM-08','config.php',r"define\('(?:DB_PASS|APP_SECRET)'"),
]
n=0
for identificador,archivo,patron in reglas:
    if objetivo=='trabajo':
        s=(base/archivo).read_text('utf8')
    else:
        s=subprocess.check_output(['git','-C',str(base),'show',objetivo+':'+archivo]).decode()
    lineas=[str(i) for i,l in enumerate(s.splitlines(),1) if re.search(patron,l)]
    n+=len(lineas)
    print(f'{identificador} {archivo}: '+(', '.join(lineas) if lineas else 'sin coincidencia'))
print(f'Líneas coincidentes: {n}. Revisión dirigida; no equivale a un análisis exhaustivo.')
if objetivo=='trabajo' and n: sys.exit(1)

