-- Ejecutar en MySQL (base noec_gift)

USE noec_gift;

-- Si la columna ya existe, omite esta línea.
ALTER TABLE regalos
  ADD COLUMN tematica VARCHAR(20) NOT NULL DEFAULT 'cumpleanos'
  COMMENT 'cumpleanos | navidad'
  AFTER favorito;

INSERT INTO configuracion (clave, valor)
SELECT 'tematica_activa', 'cumpleanos'
WHERE NOT EXISTS (
  SELECT 1 FROM configuracion WHERE clave = 'tematica_activa'
);