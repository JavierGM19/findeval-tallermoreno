<?php
use PHPUnit\Framework\TestCase;
require_once __DIR__.'/../registro.php';
final class RegistroTest extends TestCase {
    private mysqli $db;
    protected function setUp(): void {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $schema=getenv('TM_QA_SCHEMA');
        if (!is_string($schema) || !preg_match('/^tmqa_[a-f0-9]{12}$/D',$schema)) throw new RuntimeException('Usa tests/ejecutar.sh para crear una BD temporal');
        $this->db=new mysqli('localhost','tmpruebas','',$schema);
        $this->db->query('DELETE FROM citas');$this->db->query('DELETE FROM clientes');
    }
    protected function tearDown(): void { $this->db->close(); }
    private function datos(): array {
        return ['nombre'=>"Taller D'Olmo",'email'=>'qa@example.test','matricula'=>'3456QA','fecha'=>'2028-03-01','tipo'=>'revision'];
    }
    public function testGuardaClienteYCitaConSuEstadoInicial(): void {
        $cita=registrar_cita($this->db,$this->datos());
        $q=$this->db->prepare('SELECT nombre, estado, observaciones FROM clientes JOIN citas ON clientes.id=citas.cliente_id WHERE citas.id=?');
        $q->bind_param('i',$cita['id']);$q->execute();
        self::assertSame(["Taller D'Olmo",'pendiente',''],$q->get_result()->fetch_row());
    }
    public function testElExpedienteEsAleatorioYSirveParaConsultarLaCita(): void {
        $cita=registrar_cita($this->db,$this->datos());
        self::assertTrue(expediente_valido($cita['expediente']));
        $q=$this->db->prepare('SELECT matricula FROM citas WHERE expediente=?');
        $q->bind_param('s',$cita['expediente']);$q->execute();
        self::assertSame('3456QA',$q->get_result()->fetch_row()[0]);
    }
    public function testSolicitudesDistintasTienenIdYExpedientePropios(): void {
        $a=registrar_cita($this->db,$this->datos());
        $b=registrar_cita($this->db,$this->datos());
        self::assertNotSame($a['id'],$b['id']);
        self::assertNotSame($a['expediente'],$b['expediente']);
        self::assertSame('2',$this->db->query('SELECT COUNT(*) FROM citas')->fetch_row()[0]);
    }
    public function testUnFalloDeEscrituraRevierteTambienElCliente(): void {
        $this->db->query("CREATE TRIGGER simular_fallo BEFORE INSERT ON citas FOR EACH ROW SIGNAL SQLSTATE '45000' SET MESSAGE_TEXT='Fallo de prueba'");
        try {
            registrar_cita($this->db,$this->datos()); self::fail('Se esperaba el fallo de la segunda escritura');
        } catch (mysqli_sql_exception $e) {
            self::assertSame('45000',$e->getSqlState());
        } finally {
            $this->db->query('DROP TRIGGER simular_fallo');
        }
        self::assertSame('0',$this->db->query('SELECT COUNT(*) FROM clientes')->fetch_row()[0]);
    }
}

