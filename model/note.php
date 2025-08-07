<?php
require_once 'database.php';

class Note{
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    // Créer une note
    public function create($id_etudiant, $id_matiere_specialite, $note) {
        $sql = 'INSERT INTO note (idetudiant, id_matiere_specialite, note) VALUES (?, ?, ?)';
        $params = array($id_etudiant, $id_matiere_specialite, $note);
        return $this->database->request($sql, $params);
    }

    // Lire une note par son ID
    public function read($id_note) {
        $sql = 'SELECT n.*, e.*, m.nom_matiere, ms.credit
                FROM note n
                JOIN etudiant e ON n.idetudiant = e.idetudiant
                JOIN matiere_specialite ms ON n.id_matiere_specialite = ms.id_matiere_specialite
                 JOIN semestre s ON ms.id_semestre = s.id_semestre
                JOIN matiere m ON ms.id_matiere = m.id_matiere
                where n.id_note=?';
        $params = array($id_note);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, true);
    }

    // public function calculMoyenneSemestre($idetudiant, $semestre) {
    //     $sql = 'SELECT AVG(n.note * ms.credit) / SUM(ms.credit) AS moyenne_ponderee
    //             FROM note n
    //             JOIN matiere_specialite ms ON n.id_matiere_specialite = ms.id_matiere_specialite
    //             WHERE n.idetudiant = ? AND ms.id_semestre = ?';
    //     $params = array($idetudiant, $semestre);
    //     $req = $this->database->request($sql, $params);
    //     return $this->database->recover($req, true);
    // }

    // Lire toutes les notes avec jointures
    public function readAll() {
        $sql = 'SELECT  n.*, e.nom,e.*, m.nom_matiere, ms.credit
                FROM note n
                JOIN etudiant e ON n.idetudiant = e.idetudiant
                JOIN matiere_specialite ms ON n.id_matiere_specialite = ms.id_matiere_specialite
                 JOIN semestre s ON ms.id_semestre = s.id_semestre
                JOIN matiere m ON ms.id_matiere = m.id_matiere';
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, false);
    }

    public function readDistinctNotes() {
        $sql = 'SELECT n.id_note, e.matricule, e.nom
                FROM note n
                JOIN etudiant e ON n.idetudiant = e.idetudiant
                WHERE n.id_note IN (
                    SELECT MIN(n2.id_note)
                    FROM note n2
                    GROUP BY n2.idetudiant
                )';
        $req = $this->database->request($sql, null);
        return $this->database->recover($req, false);
    }
    
    


    public function calculMoyenne($idetudiant){
        $sql="SELECT 
    e.idetudiant,
    e.nom, 
    e.prenom,
    s.nom_semestre,
    SUM(n.note * ms.credit) / SUM(ms.credit) AS moyenne_ponderee
FROM 
    note n
JOIN 
    etudiant e ON n.idetudiant = e.idetudiant
JOIN 
    matiere_specialite ms ON n.id_matiere_specialite = ms.id_matiere_specialite
JOIN 
    semestre s ON ms.id_semestre = s.id_semestre
    WHERE e.idetudiant=?
GROUP BY 
    e.idetudiant, e.nom, e.prenom, s.nom_semestre
ORDER BY 
    e.nom, e.prenom, s.nom_semestre
    
    ";
       $params=array($idetudiant);
       $req = $this->database->request($sql,$params);
       return $this->database->recover($req, true);
        
    }

    // Modifier une note
    public function update($id_note, $id_etudiant, $id_matiere_specialite, $note) {
        $sql = 'UPDATE note SET idetudiant = ?, id_matiere_specialite = ?, note = ? WHERE id_note = ?';
        $params = array($id_etudiant, $id_matiere_specialite, $note, $id_note);
        return $this->database->request($sql, $params);
    }

    // Supprimer une note
    public function delete($id_note) {
        $sql = 'DELETE FROM note WHERE id_note = ?';
        $params = array($id_note);
        return $this->database->request($sql, $params);
    }
    public function noteExists($id_etudiant, $id_matiere_specialite) {
        $sql = 'SELECT COUNT(*) as count FROM note WHERE idetudiant = ? AND id_matiere_specialite = ?';
        $params = array($id_etudiant, $id_matiere_specialite);
        $req = $this->database->request($sql, $params);
        $result = $this->database->recover($req, true);
        return $result->count > 0;
    }
   
 

    public function getNotesBySemestre($idetudiant, $nom_semestre) {
        $sql = "SELECT M.code, M.nom_matiere, MS.credit, N.note
                FROM note AS N
                LEFT JOIN matiere_specialite AS MS ON N.id_matiere_specialite = MS.id_matiere_specialite
                LEFT JOIN matiere AS M ON MS.id_matiere = M.id_matiere
                LEFT JOIN semestre AS S ON MS.id_semestre = S.id_semestre
                WHERE N.idetudiant = ? AND S.nom_semestre = ?";
        $params = array($idetudiant, $nom_semestre);
        $req = $this->database->request($sql, $params);
        return $this->database->recover($req, false); // false = retourne un tableau
    }

    public function calculMoyenneSemestre($idetudiant, $nom_semestre) {
        $sql = "SELECT N.note, MS.credit
                FROM note AS N
                LEFT JOIN matiere_specialite AS MS ON N.id_matiere_specialite = MS.id_matiere_specialite
                LEFT JOIN semestre AS S ON MS.id_semestre = S.id_semestre
                WHERE N.idetudiant = ? AND S.nom_semestre = ?";
        $params = array($idetudiant, $nom_semestre);
        $req = $this->database->request($sql, $params);
        $notes = $this->database->recover($req, false);
    
        $somme_ponderee = 0;
        $total_credits = 0;
    
        foreach ($notes as $note) {
            $somme_ponderee += $note->note * $note->credit;
            $total_credits += $note->credit;
        }
    
        if ($total_credits > 0) {
            return round($somme_ponderee / $total_credits, 2);
        } else {
            return 0;
        }
    }

    public function calculMoyenneAnnuelle($idetudiant) {
        $moy1 = $this->calculMoyenneSemestre($idetudiant, 1);
        $moy2 = $this->calculMoyenneSemestre($idetudiant, 2);
    
        if ($moy1 >= 0 && $moy2 >= 0) {
            return round(($moy1 + $moy2) / 2, 2);
        } else {
            return max($moy1, $moy2);
        }
    }

    public function getMention($moyenne) {
        if ($moyenne >= 16) {
            return "Très bien";
        } elseif ($moyenne >= 14) {
            return "Bien";
        } elseif ($moyenne >= 12) {
            return "Assez bien";
        } elseif ($moyenne >= 10) {
            return "Passable";
        } else {
            return "Insuffisant";
        }
    }
    

    
}
?>
