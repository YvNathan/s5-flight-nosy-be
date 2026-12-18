CREATE TRIGGER IF NOT EXISTS trg_reservation_chevauchement
BEFORE INSERT ON reservation
WHEN NEW.statut = 'CONFIRMEE'
BEGIN
    SELECT RAISE(ABORT, 'CHEVAUCHEMENT')
    WHERE EXISTS (
        SELECT 1 FROM reservation
        WHERE id_bungalow = NEW.id_bungalow
        AND statut = 'CONFIRMEE'         
        AND arrivee < NEW.depart         
        AND depart > NEW.arrivee
    );                             
END;      