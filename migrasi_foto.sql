ALTER TABLE alat ADD COLUMN foto VARCHAR(150) NULL AFTER kondisi;
UPDATE alat SET foto='img/seed/tenda.svg' WHERE nama='Tenda Dome 4 Orang';
UPDATE alat SET foto='img/seed/carrier.svg' WHERE nama='Carrier 60L';
UPDATE alat SET foto='img/seed/kompor.svg' WHERE nama='Kompor Portable';
UPDATE alat SET foto='img/seed/sleepingbag.svg' WHERE nama='Sleeping Bag Polar';
UPDATE alat SET foto='img/seed/matras.svg' WHERE nama='Matras Gulung';
UPDATE alat SET foto='img/seed/headlamp.svg' WHERE nama='Headlamp 300 Lumen';
