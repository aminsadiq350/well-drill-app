# 🛠️ **Author:** Amin Sadiq | Well Drill App
**Tech Stack:** Laravel 12 (Backend) · Vue.js 3 (Frontend) · Tailwind CSS · MySQL · Chart.js · Lama (Bytez.com AI Model)  
**Deployment Target:** AWS (EC2)<br>
**Live URL:** [https://cambioml.vividmedia.ae](https://cambioml.vividmedia.ae)

---

## 📑 Table of Contents
1. [Overview](#overview)  
2. [Design Document](#design-document)  
   - [Problem Statement](#problem-statement)  
   - [Requirements](#requirements)  
   - [Proposed Architecture](#proposed-architecture)  
   - [Architecture Diagram](#architecture-diagram)  
   - [Analysis](#analysis)  
   - [Implementation and Deployment](#implementation-and-deployment)  
   - [Maintenance and Monitoring](#maintenance-and-monitoring)  
3. [Tech Stack](#tech-stack)  
4. [Setup Instructions](#setup-instructions)  
5. [CI/CD Pipeline](#cicd-pipeline)  
6. [Demo Video](#demo-video)  
7. [Deployment](#deployment)  
8. [Contact](#contact)

---

## 🧩 Overview
**Well Drill App** is an intelligent web platform designed to visualize subsurface rock compositions and assist geologists with AI-driven drilling insights.  
Users can upload well log data, visualize composition through dynamic charts, and generate geological insights using integrated AI models.

---

## 🧠 Design Document

### 🧱 Problem Statement
In geological drilling, understanding the subsurface composition is critical for decision-making. Traditional methods rely on manual interpretation of well log data, which is time-consuming, error-prone, and lacks predictive assistance.

The **Well Drill App** solves this by:
- Automating data parsing and visualization  
- Offering real-time rock composition analysis  
- Leveraging AI (via Lama model on Bytez) to interpret geological data intelligently  

---

### 📋 Requirements

#### Functional
- Upload and parse well log files  
- Store and retrieve data via MySQL  
- Display interactive composition and log charts (Chart.js)  
- Provide AI-powered geological insights via Lama API on Bytez  
- Offer filtering, dark/light mode (future enhancement)  

#### Non-Functional
- Scalable cloud-based architecture (AWS)  
- Secure file storage and API endpoints  
- Continuous Integration and Deployment through GitHub Actions  
- Responsive design (TailwindCSS + Vue.js frontend)  

---

### 🏗️ Proposed Architecture

#### Overview
The architecture follows a **modular full-stack structure** combining **Laravel 12** (backend) and **Vue.js** (frontend).  
The backend handles file parsing, AI integration, and API management, while the frontend manages visualization and user interaction.

- **Frontend (Vue.js + Tailwind):**  
  Handles UI, uploads, filters, and Chart.js-based data visualization.
  
- **Backend (Laravel 12):**  
  Processes data, communicates with the Lama model API (via Bytez), and serves structured data to the frontend.
  
- **Database (MySQL):**  
  Cloud-hosted on AWS for storing parsed drilling data and metadata.
  
- **AI Integration:**  
  Lama (via [Bytez.com/models](https://bytez.com/models)) is used for geological interpretation and natural language insights.

- **Hosting:**  
  Deployed on **AWS EC2** using Nginx, with CI/CD via GitHub Actions.

---

### 🗺️ Architecture Diagram
```plaintext
        ┌────────────────────┐
        │   User Interface   │
        │ (Vue.js + Tailwind)│
        └─────────┬──────────┘
                  │
                  ▼
        ┌────────────────────┐
        │     Laravel API    │
        │ (Data + AI Bridge) │
        └─────────┬──────────┘
                  │
         ┌────────┴────────┐
         ▼                 ▼
┌────────────────┐   ┌────────────────────┐
│   AWS DB       │   │  Bytez AI (Lama)   │
│  (MySQL Cloud) │   │ Geological Insights│
└────────────────┘   └────────────────────┘
                  │
                  ▼
          ┌────────────────┐
          │   Chart.js UI  │
          │  Visual Output │
          └────────────────┘
```

---

### 📊 Analysis

The architecture emphasizes:

* **Scalability:** AWS infrastructure allows horizontal scaling for increased load.
* **Reliability:** CI/CD ensures automatic testing and deployment, reducing downtime.
* **Maintainability:** Clear separation between backend logic, AI services, and frontend UI.
* **Performance:** Cached dependencies and minimized bundle builds ensure faster response.
* **Security:** Use of environment variables, SSL, and controlled API keys for Bytez integration.

---

### ⚙️ Implementation and Deployment

#### Implementation Summary:

* **Frontend:** Vue.js app for upload, filtering, and visualization with Chart.js
* **Backend:** Laravel 12 REST API for file parsing, AI calls, and data management
* **AI Model:** Lama (via Bytez.com API) integrated using Laravel HTTP client
* **Database:** AWS (MySQL) for persistent well data storage
* **Styling:** TailwindCSS for clean, responsive UI

#### Deployment Summary:

* Hosted on **AWS EC2** under domain: [https://cambioml.vividmedia.ae](https://cambioml.vividmedia.ae)
* Reverse proxy via **Nginx**
* Automatic build and deploy pipeline using **GitHub Actions**

---

### 🛠️ Maintenance and Monitoring

* **Logging:** Centralized Laravel logs
* **Backups:** Daily database snapshots via AWS automated backups (setup if needed)
* **Error Alerts:** Email + Slack notifications from GitHub Actions (setup if needed)

---

## 💻 Tech Stack

| Layer          | Technology                        |
| -------------- | --------------------------------- |
| Frontend       | Vue.js, TailwindCSS, Chart.js     |
| Backend        | Laravel 12 (PHP 8.3)              |
| Database       | MySQL (AWS)                    	 |
| AI Integration | Lama Model via Bytez API          |
| Hosting        | AWS EC2 + Nginx                   |
| CI/CD          | GitHub Actions                    |

---

## ⚙️ Setup Instructions

### Prerequisites

* PHP 8.3+
* Composer
* Node.js 18+
* NPM
* MySQL Database

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/aminsadiq350/well-drill-app.git

# 2. Install backend dependencies
composer install --no-dev

# 3. Install frontend dependencies
npm install

# 4. Create environment file
cp .env.example .env

# 5. Generate Laravel key
php artisan key:generate

# 6. Configure .env (DB, Bytez API keys, AWS setup)

# 7. Run migrations
php artisan migrate

# 8. Build frontend
npm run build

```

---

## 🔁 CI/CD Pipeline

A GitHub Actions pipeline is configured to:

1. Checkout code on push or pull request
2. Setup PHP and Composer
3. Setup Node.js and install dependencies
4. Run Laravel and Vue tests
5. Build frontend assets
6. Deploy automatically to AWS EC2 on merge to `master`

---

## 🎥 Demo Video

🎬 **Demo Duration:** 5 minutes

**Includes:**

1. Repository structure walkthrough
2. Frontend UI demonstration
3. File upload and chart visualization
4. AI-powered geological insight generation (via Lama)
5. Deployment overview on AWS

Demo video available at: [https://www.loom.com/share/1aae3177bf9d4bbb918f68575b066406?sid=8b5b034b-ef18-4c16-bfa7-d9bfb55298dc](https://www.loom.com/share/1aae3177bf9d4bbb918f68575b066406?sid=8b5b034b-ef18-4c16-bfa7-d9bfb55298dc)

---

## 🚀 Deployment

The Well Drill App is deployed on **AWS** and accessible publicly:

🌐 **Production URL:** [https://cambioml.vividmedia.ae](https://cambioml.vividmedia.ae)
🟢 **Environment:** Production
🔁 **Branch:** `master`
⚙️ **CI/CD:** GitHub Actions with automated build & deploy

---

## 📬 Contact

For project inquiries or collaboration:

**GitHub:** [aminsadiq350](https://github.com/aminsadiq350)
**Email:** [s.amin@prodigitaldesigns.com](mailto:s.amin@prodigitaldesigns.com)
```
