
**Author:** Amin Sadiq

# 🛠️ Well Drill App

**Tech Stack:** Laravel 12 (Backend) · Vue.js 3 (Frontend) · Tailwind CSS · MySQL · Chart.js · TinyLlama/TinyLlama-1.1B-Chat-v1.0 (Bytez Chatbot API)  
**Deployment Target:** DigitalOcean (Cloud Hosted)

---

## 📑 Table of Contents

1. [Project Overview](#project-overview)  
2. [Design Document](#design-document)  
   - [1. Problem Statement](#1-problem-statement)  
   - [2. Requirements](#2-requirements)  
     - [2.1 Functional Requirements](#21-functional-requirements)  
     - [2.2 Non-functional Requirements](#22-non-functional-requirements)  
   - [3. Proposed Architecture](#3-proposed-architecture)  
     - [3.1 Component Overview](#31-component-overview)  
     - [3.2 Architecture Diagram](#32-architecture-diagram)  
   - [4. Data Flow](#4-data-flow)  
5. [Features](#5-features)  
6. [Local Development Setup](#6-local-development-setup)  
7. [CI/CD Pipeline](#7-cicd-pipeline)  
8. [Deployment](#8-deployment)  
9. [Demo Video](#9-demo-video)  
10. [Maintainers & Reviewers](#10-maintainers--reviewers)  
11. [Submission Notes](#11-submission-notes)  

---

## 🚀 Project Overview

**Well Drill App** is an intelligent web application designed to visualize subsurface rock compositions and assist geologists with AI-driven drilling insights.  
It provides an interactive dashboard to upload and analyze well data, display depth-based charts, and interact with an AI chatbot capable of explaining drilling data in natural language.

This project demonstrates **frontend engineering, backend integration, AI interaction, responsive design, and CI/CD practices**.

---

## 🧾 Design Document

### 1. Problem Statement
Geologists and drilling engineers need a streamlined way to **visualize and analyze well drilling data**, including rock compositions, sonic travel times (DT), and gamma-ray readings (GR).  
Existing tools often lack **intuitive dashboards, AI assistance, and seamless data integration**, making it difficult to interpret complex subsurface data quickly.

**Solution:**  
Well Drill App provides:
- An interactive dashboard for multiple wells
- AI-powered insights through a chatbot interface
- Dynamic data visualization (charts and tables)
- Responsive UI for desktop, tablet, and mobile

---

### 2. Requirements

#### 2.1 Functional Requirements
- Display a **list of wells** with names and depths
- Select a well to view detailed data
- Upload well drilling data (Excel/CSV)
- Parse and persist uploaded data in **MySQL**
- Visualize:
  - **Rock Composition:** %SH, %SS, %LS, %DOL, %ANH, %Coal, %Salt
  - **DT** and **GR** curves
- AI Chatbot capable of explaining uploaded data
- Fully responsive design

#### 2.2 Non-functional Requirements
- High code maintainability and modularity
- Efficient frontend-backend communication
- CI/CD pipeline for automated testing and builds
- Secure handling of uploaded files and API keys
- Scalable for multiple wells and large datasets

---

### 3. Proposed Architecture

#### 3.1 Component Overview

| Layer       | Technology                | Description                                         |
|------------ |---------------------------|--------------------------------------------------- |
| Frontend    | Vue.js 3 + Tailwind CSS   | Dashboard, well list panel, file upload, Chart.js visualization, chatbot UI |
| Backend     | Laravel 12 (PHP 8.2)      | API routes for file upload, chatbot requests, database interactions |
| Database    | MySQL (DigitalOcean)       | Persistent storage for well data                  |
| AI Service  | Microsoft PHI 3 Mini       | Natural language processing for chatbot           |
| CI/CD       | GitHub Actions             | Automated build, test, and prepare deployment     |

---

#### 3.2 Architecture Diagram

                          ┌──────────────────────────┐
                          │        Frontend          │
                          │  Vue.js + Tailwind CSS   │
                          │  - File Upload           │
                          │  - Well Visualization    │
                          │  - Chatbot Interface     │
                          └──────────┬───────────────┘
                                     │
                          API Calls (Axios / REST)
                                     │
                          ┌──────────▼───────────────┐
                          │        Backend           │
                          │   Laravel 12 (PHP 8.2)   │
                          │   - Data Parsing         │
                          │   - File Storage         │
                          │   - Chatbot Endpoint     │
                          └──────────┬───────────────┘
                                     │
                          MySQL (DigitalOcean Managed DB)
                                     │
                          ┌──────────▼───────────────┐
                          │       AI Service         │
                          │   Microsoft PHI 3 Mini   │
                          │   - Data Explanation     │
                          └──────────────────────────┘

4. Data Flow
User selects a well from the sidebar.
Uploads an Excel/CSV file containing well drilling data.
Backend parses and stores the data in MySQL.
Chart.js dynamically renders:
Rock composition (%SH, %SS, %LS, %DOL, %ANH, %Coal, %Salt)
DT and GR curves
User queries chatbot; backend calls PHI 3 Mini API; response displayed in UI.

5. Features
Well List Panel: Sidebar with wells and depths; dynamic selection updates dashboard.
File Upload & Visualization: Upload Excel/CSV files; persistent storage; charts update automatically.
Chart.js Visualizations: Stacked bar for rock composition, line charts for DT and GR.
AI Chatbot: Microsoft PHI 3 Mini integrated via backend; explains uploaded data in natural language.
Responsive UI: Tailwind CSS ensures smooth display on desktop, tablet, and mobile.
CI/CD: GitHub Actions workflow automates testing, linting, and build processes.

6. Local Development Setup
Prerequisites
PHP 8.2+
Composer
Node.js 18+
MySQL (local or cloud)
Backend Setup
git clone [REPO_LINK]
cd well-drill-app

composer install
cp .env.example .env
php artisan key:generate

# Configure database credentials in .env
php artisan migrate
php artisan serve
Frontend Setup
npm install
npm run dev
Access app:
Backend: http://localhost:8000
Frontend: http://localhost:5173

7. CI/CD Pipeline
Triggered on push to main branch.
Steps:
Checkout code
Setup PHP & Composer dependencies
Setup Node.js & NPM dependencies
Run PHPUnit tests
Lint and build frontend assets
(Optional) Deploy to DigitalOcean
Workflow file: .github/workflows/main.yml

8. Deployment
Host Laravel backend and Vue frontend on DigitalOcean
Configure environment variables for database and PHI API keys
Set up HTTPS and domain routing
Use CI/CD for automated builds and tests
Verify file upload, charts, and chatbot functionality

9. Demo Video
5-minute demo script includes:
Project overview & architecture explanation
UI walkthrough (well list, file upload, chart visualization)
Chatbot integration demo
Backend & database integration
CI/CD pipeline explanation
(Video link placeholder: [Demo Video Link Here])

10. Maintainers & Reviewers
Developer: [Your Name Here]Reviewers: Lingjiekong, ghamry03, goldmermaid, techwithanirudh, EnergentAI

11. Submission Notes
All work committed to a private GitHub repository
README contains the design document and instructions
Repository link and deployed app URL to be shared in email to Energent.ai
⚠️ Confidentiality Notice:This document contains proprietary information intended for Energent.ai review only. Redistribution or reuse without consent is prohibited.
