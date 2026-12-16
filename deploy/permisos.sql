CREATE USER IF NOT EXISTS 'tmreservas'@'localhost' IDENTIFIED VIA unix_socket;
CREATE USER IF NOT EXISTS 'tmpersonal'@'localhost' IDENTIFIED VIA unix_socket;
GRANT INSERT(nombre,email) ON tallermoreno.clientes TO 'tmreservas'@'localhost';
GRANT INSERT(fecha,cliente_id,matricula,tipo,observaciones,expediente) ON tallermoreno.citas TO 'tmreservas'@'localhost';
GRANT SELECT(expediente,fecha,matricula,tipo,estado) ON tallermoreno.citas TO 'tmreservas'@'localhost';
GRANT SELECT ON tallermoreno.personal TO 'tmpersonal'@'localhost';
GRANT SELECT ON tallermoreno.clientes TO 'tmpersonal'@'localhost';
GRANT SELECT,UPDATE(estado,observaciones) ON tallermoreno.citas TO 'tmpersonal'@'localhost';

