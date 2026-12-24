USE kraya_db;
-- client
INSERT INTO client (client_id, nom, prenom, telephone, email, ville, date_obt_permis) VALUES
(1, 'El Amrani', 'Karim', '0612345601', 'karim.elamrani@exemple.ma', 'Nador', '2015-06-12'),
(2, 'Benali', 'Sara', '0623456702', 'sara.benali@exemple.ma', 'Nador', '2019-03-04'),
(3, 'Ouazzani', 'Mehdi', '0634567803', 'mehdi.ouazzani@exemple.ma', 'Selouane', '2012-11-20'),
(4, 'Haddou', 'Nadia', '0645678904', 'nadia.haddou@exemple.ma', 'Nador', '2020-09-15'),
(5, 'Martin', 'Julien', '0656789005', 'julien.martin@exemple.fr', 'Lyon', '2010-01-08'),
(6, 'Ait Brahim', 'Youssra', '0667890106', 'youssra.aitbrahim@exemple.ma', 'Zaio', '2018-07-30'),
(7, 'Tahiri', 'Omar', '0678901207', 'omar.tahiri@exemple.ma', 'Nador', '2016-05-22'),
(8, 'Rahmouni', 'Imane', '0689012308', 'imane.rahmouni@exemple.ma', 'Al Hoceima', '2021-02-11'),
(9, 'Garcia', 'Lucia', '0690123409', 'lucia.garcia@exemple.es', 'Malaga', '2014-10-03'),
(10, 'Bouzid', 'Anas', '0601234510', 'anas.bouzid@exemple.ma', 'Nador', '2022-12-01');

-- vehicule
INSERT INTO vehicule (vehicule_id, immatriculation, marque, modele, annee, carburant, couleur, prix_par_jour, kilometrage) VALUES
(1, '48213-A-6', 'Dacia', 'Logan', 2021, 'diesel', 'blanc', 25000, 45200),
(2, '51877-B-6', 'Renault', 'Clio 5', 2022, 'essence', 'gris', 30000, 31800),
(3, '60342-A-6', 'Peugeot', '208', 2023, 'essence', 'rouge', 35000, 18900),
(4, '37129-D-6', 'Hyundai', 'Accent', 2020, 'diesel', 'noir', 28000, 78400),
(5, '55901-B-6', 'Dacia', 'Duster', 2022, 'diesel', 'bleu', 45000, 40150),
(6, '62458-A-6', 'Toyota', 'Corolla Hybride', 2024, 'hybride', 'blanc', 60000, 9600);

-- reservation
INSERT INTO reservation (reservation_id, client_id, vehicule_id, date_de_debut, date_de_fin, prix_par_jour, caution, status, date_de_creation) VALUES
(1, 1, 1, '2026-09-05', '2026-09-08', 25000, 200000, 'terminee', '2026-09-05'),
(2, 5, 6, '2026-09-10', '2026-09-20', 60000, 500000, 'terminee', '2026-09-10'),
(3, 2, 2, '2026-09-12', '2026-09-14', 30000, 150000, 'terminee', '2026-09-12'),
(4, 7, 5, '2026-09-18', '2026-09-25', 45000, 300000, 'terminee', '2026-09-18'),
(5, 3, 4, '2026-09-28', '2026-10-01', 28000, 0, 'terminee', '2026-09-28'),
(6, 9, 3, '2026-10-02', '2026-10-12', 35000, 250000, 'terminee', '2026-10-02'),
(7, 1, 2, '2026-10-10', '2026-10-12', 30000, 150000, 'terminee', '2026-10-10'),
(8, 4, 1, '2026-10-15', '2026-10-18', 25000, 200000, 'annulee', '2026-10-15'),
(9, 7, 6, '2026-10-20', '2026-10-23', 60000, 400000, 'terminee', '2026-10-20'),
(10, 6, 5, '2026-10-28', '2026-11-02', 45000, 300000, 'terminee', '2026-10-28'),
(11, 8, 3, '2026-11-05', '2026-11-07', 35000, 200000, 'terminee', '2026-11-05'),
(12, 2, 4, '2026-11-10', '2026-11-15', 28000, 150000, 'terminee', '2026-11-10'),
(13, 7, 1, '2026-11-14', '2026-11-16', 25000, 200000, 'terminee', '2026-11-14'),
(14, 1, 6, '2026-11-20', '2026-11-24', 60000, 400000, 'terminee', '2026-11-20'),
(15, 5, 5, '2026-12-01', '2026-12-05', 45000, 300000, 'annulee', '2026-12-01'),
(16, 3, 3, '2026-12-10', '2026-12-18', 35000, 200000, 'en_cours', '2026-12-10'),
(17, 4, 1, '2026-12-12', '2026-12-20', 25000, 200000, 'en_cours', '2026-12-12'),
(18, 6, 2, '2026-12-19', '2026-12-22', 30000, 150000, 'confirmee', '2026-12-19'),
(19, 9, 6, '2026-12-23', '2027-01-03', 60000, 500000, 'confirmee', '2026-12-23'),
(20, 8, 4, '2026-12-26', '2026-12-28', 28000, 150000, 'en_attente', '2026-12-26'),
(21, 7, 5, '2027-01-05', '2027-01-09', 45000, 300000, 'en_attente', '2027-01-05'),
(22, 2, 1, '2027-01-15', '2027-01-17', 25000, 200000, 'confirmee', '2027-01-15');

-- entretien
INSERT INTO entretien (entretien_id, vehicule_id, type, date_prevue, date_realisee, cout) VALUES
(1, 1, 'vidange', '2026-09-20', '2026-09-20', 45000),
(2, 4, 'pneus', '2026-10-05', '2026-10-06', 180000),
(3, 6, 'revision', '2026-10-28', '2026-10-29', 120000),
(4, 5, 'freins', '2026-11-05', '2026-11-05', 65000),
(5, 2, 'vidange', '2026-11-18', '2026-11-18', 40000),
(6, 3, 'controle technique', '2026-12-28', NULL, 30000),
(7, 4, 'courroie distribution', '2027-01-08', NULL, 250000),
(8, 1, 'vidange', '2027-01-02', NULL, 45000),
(9, 6, 'revision', '2027-03-15', NULL, 120000);
  
-- paiement
INSERT INTO paiement (paiement_id, reservation_id, montant, mode, date_paiement) VALUES
(1, 1, 75000, 'especes', '2026-09-08'),
(2, 2, 300000, 'carte', '2026-09-10'),
(3, 2, 300000, 'carte', '2026-09-20'),
(4, 3, 60000, 'especes', '2026-09-14'),
(5, 4, 315000, 'virement', '2026-09-25'),
(6, 5, 84000, 'especes', '2026-10-01'),
(7, 6, 350000, 'carte', '2026-10-12'),
(8, 7, 60000, 'especes', '2026-10-12'),
(9, 9, 180000, 'carte', '2026-10-23'),
(10, 10, 225000, 'virement', '2026-11-02'),
(11, 11, 70000, 'especes', '2026-11-07'),
(12, 12, 100000, 'especes', '2026-11-15'),
(13, 13, 50000, 'especes', '2026-11-16'),
(14, 14, 240000, 'carte', '2026-11-24'),
(15, 16, 140000, 'especes', '2026-12-10'),
(16, 17, 100000, 'especes', '2026-12-12'),
(17, 19, 200000, 'virement', '2026-12-01'),
(18, 12, 40000, 'especes', '2026-11-30');
 