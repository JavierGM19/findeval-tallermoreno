<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__.'/../reglas.php';
require_once __DIR__.'/../tarifas.php';
final class ReglasTest extends TestCase {
    private function solicitud(): array {
        return ['nombre'=>'  Inés Sol  ','email'=>'ines@example.test','matricula'=>'ab-23','fecha'=>'2027-01-15','tipo'=>'frenos'];
    }
    public function testNormalizaYAdmiteElDiaActual(): void {
        $r=leer_cita($this->solicitud(),'2027-01-15');
        self::assertSame('Inés Sol',$r['nombre']); self::assertSame('AB-23',$r['matricula']);
    }
    public static function datosInvalidos(): array {
        return [['nombre','X'],['nombre',str_repeat('a',81)],['email','sin-arroba'],['email',[]],
                ['matricula',''],['matricula',str_repeat('A',16)],['tipo','pintura'],
                ['fecha','2027-02-31'],['fecha','2027-1-15'],['fecha','2027-01-14']];
    }
    /** @dataProvider datosInvalidos */
    public function testRechazaElCampoInvalido(string $campo,mixed $valor): void {
        $r=$this->solicitud();$r[$campo]=$valor;
        self::assertNull(leer_cita($r,'2027-01-15'));
    }
    public function testCampoObligatorio(): void {
        $r=$this->solicitud();unset($r['nombre']);self::assertNull(leer_cita($r,'2027-01-15'));
    }
    public static function tarifas(): array {
        return [['revision',60,2,73.0],['frenos',60,3,106.2],['emision',0,0,35.0],['diagnostico',-4,2,55.0],['otro',0,1,0.0],['revision',1,3,40.92]];
    }
    /** @dataProvider tarifas */
    public function testPrecio(string $tipo,int $minutos,int $fidelidad,float $esperado): void {
        self::assertSame($esperado,calcular_precio($tipo,$minutos,$fidelidad));
    }
    public function testEstados(): void {
        foreach (['pendiente','en_taller','listo','entregado'] as $s) self::assertTrue(estado_valido($s));
        self::assertFalse(estado_valido('desconocido'));
    }
    public function testIdentificadorDePresupuesto(): void {
        self::assertTrue(nombre_presupuesto('PRES-2026-001.txt'));
        foreach (['otro.txt','PRES-2026-001.pdf',null,[]] as $n) self::assertFalse(nombre_presupuesto($n));
    }
    public function testSalidaHtmlDeTexto(): void {
        self::assertSame('Sol &amp; Luna',escapar('Sol & Luna'));
    }
}

