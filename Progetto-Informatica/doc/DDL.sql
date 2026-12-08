CREATE TABLE FORNITORE (
    ID_Fornitore INT PRIMARY KEY,
    Nome_Azienda VARCHAR(100) NOT NULL,
    Indirizzo VARCHAR(150),
    Telefono VARCHAR(20),
    Email VARCHAR(100),
    Partita_IVA VARCHAR(20)
);

CREATE TABLE ARTICOLO (
    ID_Articolo INT PRIMARY KEY,
    Nome VARCHAR(100) NOT NULL,
    Descrizione VARCHAR(200),
    Quantita_Magazzino INT NOT NULL,
    Prezzo 
    Marca VARCHAR(60),
    Categoria VARCHAR(60)
);

CREATE TABLE CLIENTE (
    ID_Cliente INT PRIMARY KEY,
    Nome VARCHAR(100) NOT NULL,
    Telefono VARCHAR(20),
    Email VARCHAR(100),
    Indirizzo VARCHAR(150)
);