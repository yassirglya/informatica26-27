-- =====================================================
-- DML.sql - Inserimento dati di esempio
-- Progetto: Magazzino Ricambi Auto
-- Eseguire DOPO DDL.sql
-- =====================================================

USE magazzino_ricambi;

-- FORNITORE
INSERT INTO FORNITORE (ID_Fornitore, Nome_Azienda, Indirizzo, Telefono, Email, Partita_IVA) VALUES
(1, 'AutoRicambi Lombardia S.r.l.', 'Via dell''Industria 12, Brescia', '0301234567', 'ordini@autoricambilombardia.it', '12345678901'),
(2, 'Euro Parts S.p.A.', 'Via Torino 45, Torino', '0119876543', 'vendite@europarts.it', '23456789012'),
(3, 'Ricambi Centro Italia S.r.l.', 'Via Emilia 8, Bologna', '0515551234', 'info@ricambicentro.it', '34567890123');

-- ARTICOLO (le quantita sono gia coerenti con forniture e acquisti qui sotto)
INSERT INTO ARTICOLO (ID_Articolo, Nome, Descrizione, Quantita_Magazzino, Prezzo, Marca, Categoria) VALUES
(1, 'Filtro olio', 'Filtro olio motore universale a cartuccia', 147, 9.90, 'Bosch', 'Filtri'),
(2, 'Pastiglie freno anteriori', 'Kit pastiglie freno asse anteriore', 39, 49.90, 'Brembo', 'Freni'),
(3, 'Candela accensione', 'Candela di accensione al nichel', 192, 7.50, 'NGK', 'Motore'),
(4, 'Batteria 12V 70Ah', 'Batteria avviamento 12V 70Ah 640A', 14, 119.00, 'Varta', 'Impianto elettrico'),
(5, 'Ammortizzatore anteriore', 'Ammortizzatore a gas asse anteriore', 18, 69.00, 'Monroe', 'Sospensioni'),
(6, 'Lampadina H7', 'Lampadina alogena H7 12V 55W', 78, 14.90, 'Philips', 'Illuminazione');

-- CLIENTE
INSERT INTO CLIENTE (ID_Cliente, Nome, Cognome, Telefono, Email, Indirizzo) VALUES
(1, 'Marco', 'Rossi', '3331234567', 'marco.rossi@email.it', 'Via Verdi 10, Brescia'),
(2, 'Giulia', 'Bianchi', '3479876543', 'giulia.bianchi@email.it', 'Via Dante 22, Verona'),
(3, 'Luca', 'Ferrari', '3205551234', 'luca.ferrari@email.it', 'Piazza Duomo 3, Milano'),
(4, 'Sara', 'Conti', '3388887766', 'sara.conti@email.it', 'Via Mazzini 15, Bergamo'),
(5, 'Andrea', 'Esposito', '3665554433', 'andrea.esposito@email.it', 'Via Manzoni 7, Mantova');

-- FORNITURA (ID_Fornitura, ID_Fornitore, ID_Articolo, Data, Quantita, Prezzo_Acquisto)
INSERT INTO FORNITURA (ID_Fornitura, ID_Fornitore, ID_Articolo, Data_Fornitura, Quantita, Prezzo_Acquisto) VALUES
(1, 1, 1, '2026-01-10', 100, 4.50),
(2, 1, 3, '2026-01-10', 200, 3.20),
(3, 2, 2, '2026-01-15', 40, 28.00),
(4, 2, 5, '2026-01-15', 20, 38.00),
(5, 3, 4, '2026-01-20', 15, 75.00),
(6, 3, 6, '2026-02-01', 80, 7.00),
(7, 1, 1, '2026-03-05', 50, 4.30);

-- ACQUISTO (ID_Acquisto, ID_Cliente, ID_Articolo, Data, Quantita, Prezzo_Unitario)
INSERT INTO ACQUISTO (ID_Acquisto, ID_Cliente, ID_Articolo, Data_Acquisto, Quantita, Prezzo_Unitario) VALUES
(1, 1, 1, '2026-02-02', 2, 9.90),
(2, 2, 4, '2026-02-05', 1, 119.00),
(3, 3, 2, '2026-02-10', 1, 49.90),
(4, 1, 3, '2026-02-12', 4, 7.50),
(5, 4, 5, '2026-02-20', 2, 69.00),
(6, 5, 6, '2026-03-01', 2, 14.90),
(7, 2, 1, '2026-03-10', 1, 9.90),
(8, 4, 3, '2026-03-15', 4, 7.50);
