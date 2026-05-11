# 🌾 Smart Farm : Système de Gestion Agricole Intelligent

![Version](https://img.shields.io/badge/version-1.0.0-blue.svg)
![Symfony](https://img.shields.io/badge/Symfony-6.4-black.svg?logo=symfony)
![Java](https://img.shields.io/badge/Java-17-orange.svg?logo=java)
![License](https://img.shields.io/badge/license-Proprietary-red.svg)

**Smart Farm** est une solution complète de gestion pour les exploitations agricoles modernes. Elle se compose d'une plateforme web robuste pour l'administration et d'une application desktop performante pour le monitoring en temps réel.

---

## 🛠️ Architecture du Projet

L'écosystème Smart Farm est divisé en deux composantes principales synchronisées :

### 1. Smart_Farm_Dev (Web - Symfony)
La plateforme centrale pour la gestion administrative, financière et analytique.
- **Backend** : PHP 8.2+ / Symfony 6.4
- **Base de données** : MySQL / MariaDB
- **UI/UX** : Design moderne avec Glassmorphism, Twig & JavaScript
- **Fonctionnalités clés** :
    - 🐄 **Gestion du Cheptel** : Suivi complet des animaux et de leur santé.
    - 📈 **Production** : Monitoring des rendements (lait, œufs, etc.).
    - 💧 **Irrigation Intelligente** : Automatisation et planification de l'arrosage.
    - 💳 **Paiements** : Intégration Stripe pour les abonnements et ventes.
    - 🤖 **IA & Chatbot** : Assistant intelligent pour l'aide à la décision.

### 2. Smart_Farm (Desktop - JavaFX)
L'outil de terrain pour une gestion fluide et rapide sur poste fixe.
- **Langage** : Java 17+ / JavaFX
- **Sécurité** : Authentification synchronisée avec le web (BCrypt).
- **Fonctionnalités** :
    - 🖥️ **Dashboard Premium** : Statistiques en temps réel.
    - 👥 **Gestion des Employés** : Planning et affectation des tâches.
    - 🔄 **Synchronisation** : Base de données commune avec la version Web.

---

## 🚀 Installation & Configuration

### Prérequis
- PHP 8.2+ & Composer
- Java 17+ & Maven
- Serveur MySQL (ex: XAMPP, WAMP)

### Installation Web (Symfony)
1. Cloner le projet :
   ```bash
   git clone https://github.com/slaheddine281/Smart_Farm_Dev.git
   ```
2. Installer les dépendances :
   ```bash
   composer install
   ```
3. Configurer le fichier `.env` (Base de données, Stripe API, Mailer).
4. Créer la base de données et lancer les migrations :
   ```bash
   php bin/console doctrine:database:create
   php bin/console doctrine:migrations:migrate
   ```
5. Lancer le serveur :
   ```bash
   symfony serve
   ```

---

## 📸 Aperçu
*(Des captures d'écran du Dashboard Web et de l'interface JavaFX peuvent être ajoutées ici)*

---

## 👨‍💻 Développeurs
- **Salah Eddine Ayedi** - *Développement Fullstack & Intégration IA*

---
© 2026 Smart Farm Project - Tous droits réservés.