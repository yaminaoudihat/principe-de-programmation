# Travaux Pratiques : Principes de Programmation
### Master 1 Informatique - Université Paris Nord

Ce dépôt regroupe l'ensemble des travaux pratiques réalisés dans le cadre du module **Principes de Programmation** en Master 1 Informatique à l'Université Paris Nord.

L'objectif de ce module est d'explorer :
- Les paradigmes de communication entre systèmes (**REST, SOAP**)
- Les architectures logicielles (**MVC, DAO**)
- Les outils modernes de déploiement (**Docker**)

---

## Auteure
**Yamina Oudihat**

---

## Structure du Dépôt

```
principe-de-programmation/
│
├── REST/               # API REST en Python avec Flask
├── DAO/                # Architecture DAO avec MySQL
├── PHP/                # Client web PHP (architecture MVC)
├── serviceSOAP/        # Service web SOAP en Java
└── docker/             # Notes de cours et exemples Docker
```

---

## Contenu des TPs

### 1. API REST (Python & Flask)
Développement d'une API de gestion d'étudiants.

- **Version standalone** : stockage en mémoire (`api_rest.py`)
- **Version MySQL** : persistance avec `mysql-connector` (`app.py`, `db.py`, `repository.py`, `config.py`)
- Fonctionnalités : CRUD complet (`GET`, `POST`, `PUT`, `DELETE`)
- Gestion des codes HTTP : `201 Created`, `404 Not Found`

---

### 2. Client Web PHP (Architecture MVC)
Consommation de l'API REST via un client PHP structuré.

- `StudentService.php` → logique métier
- `config.php` → configuration
- `students.php` → affichage
- Communication via `file_get_contents` et `json_decode`

---

### 3. Services Web SOAP (Java)
Implémentation d'un service SOAP basé sur XML.

- Technologies : `javax.jws`, `javax.xml.ws.Endpoint`
- Objets `Etudiant` sérialisables
- Publication d'un **WSDL**

---

### 4. Docker & Conteneurisation
Automatisation du déploiement des services.

- Images, conteneurs, volumes
- Bind Mounts et Volumes Docker
- Dockerfile et Docker Compose
- Conteneurisation de l'API Flask

---

## Prérequis

- Python 3.12+
- PHP 8.x
- Java JDK 8+
- MySQL (optionnel)
- Docker & Docker Compose

---

## Lancement

### API REST (Python)
```bash
pip install Flask mysql-connector-python
python api_rest.py
# Accès : http://localhost:5000/
```

### Client PHP
```bash
php -S localhost:8000
# Accès : http://localhost:8000/test_api4.php
```

### Service SOAP (Java)
```
Compiler et exécuter Application.java
# Accès : http://localhost:8888/
```