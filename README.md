# Travaux Pratiques : Principes de Programmation  
### Master 1 Informatique - Université Paris Nord  

Ce dépôt regroupe l'ensemble des projets, exercices et architectures réalisés au cours du module **Principe de Programmation** en Master 1 Informatique à l'Université Paris Nord.  

L'objectif de ce cours est d'explorer :  
- Les paradigmes de communication entre systèmes (**REST, SOAP**)  
- Les architectures logicielles (**MVC, DAO**)  
- Les outils modernes de déploiement (**Docker**)  

---

## Auteur  
**Yamina OUDIHAT**

---

## Structure du Dépôt  

Le projet est organisé en plusieurs modules technologiques :

---

### 1. API REST (Python & Flask)  

Développement d'une API de gestion d'étudiants.

Version MySQL  
- Persistance des données avec `mysql-connector`  
- Fichiers : `app.py`, `db.py`, `repository.py`, `config.py`

Version Standalone  
- Stockage en mémoire (RAM)  
- Fichier : `api_rest.py`

Fonctionnalités  
- CRUD complet : `GET`, `POST`, `PUT`, `DELETE`  
- Gestion des codes HTTP : `201 Created`, `404 Not Found`  

---

### 2. Client Web (PHP & Architecture MVC)  

Consommation de l'API REST via un client PHP structuré.

Architecture  
- `StudentService.php` → logique métier  
- `config.php` → configuration  
- `students.php` → affichage  

Communication  
- `file_get_contents`  
- `json_decode`  

---

### 3. Services Web SOAP (Java)  

Implémentation d’un service SOAP basé sur XML.

Technologies  
- `javax.jws`  
- `javax.xml.ws.Endpoint`  

Concepts  
- WebMethods  
- Objets `Etudiant` sérialisables  
- Publication d’un **WSDL**  

---

### 4. Docker & Conteneurisation  

Automatisation du déploiement des services.

Concepts abordés  
- Images  
- Conteneurs  
- Volumes : Bind Mounts / Volumes Docker  
- Dockerfile  
- Docker Compose  

Déploiement  
- Conteneurisation de l’API Flask  
- Publication sur Docker Hub  

---

## Installation et Test  

### Prérequis  
- Python 3.12+  
- PHP 8.x  
- Java JDK 8+  
- MySQL (optionnel)  
- Docker & Docker Compose  

---

### Lancement de l'API REST (Python)  

```bash
pip install Flask mysql-connector-python
python api_rest.py
```

    Accès : http://localhost:5001/ (ou 5000)

---

### Lancement du Client PHP  

```bash
php -S localhost:8000
```

    Accès : http://localhost:8000/test_api4.php  

---

### Lancement du Service SOAP (Java)  

Compiler et exécuter `Application.java`  

    Accès : http://localhost:8888/  

---

## Notes de cours  

Le fichier **cours_docker.txt** contient :  
- Commandes Docker essentielles  
- Gestion des volumes  
- Stratégies de stockage (Bind Mounts, Volumes, tmpfs)  

---

## Objectif pédagogique  

Ce projet permet de maîtriser :  
- La communication entre services  
- L’architecture logicielle  
- La conteneurisation et le déploiement moderne  
