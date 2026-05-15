# 🚀 InterviewPrep

**InterviewPrep** is a premium Laravel-based technical preparation system designed to help developers structure, track, and master their technical knowledge before high-stakes job interviews.

Built for the modern developer, it combines structured note-taking with AI-powered question generation to transform scattered knowledge into a coherent preparation roadmap.

## Dashboard
<img width="1900" height="829" alt="image" src="https://github.com/user-attachments/assets/88e33bc4-2e0c-42af-a265-3997a0bcef4e" />

## Domains
<img width="1902" height="818" alt="image" src="https://github.com/user-attachments/assets/efb315f2-c423-4aea-827d-2f445fff77d6" />

## Concept
<img width="1896" height="822" alt="image" src="https://github.com/user-attachments/assets/18300baa-3c64-46ce-8729-4b939dccf94e" />

## Archives
<img width="1908" height="822" alt="image" src="https://github.com/user-attachments/assets/90ea4b86-cc76-443a-aa5d-5507f1b3df44" />

---

## ✨ Key Features

### 📂 Domain-Based Organization
Organize your technical knowledge by core domains (Laravel, MySQL, REST API, OOP, System Design, etc.). Each domain acts as a container for specific concepts.

### 🧠 Concept Mastery Tracking
- **Detailed Notes**: Write personal explanations for each concept to reinforce learning.
- **Difficulty Levels**: Categorize concepts by seniority (Junior, Mid, Senior).
- **Status Management**: Track your progress with statuses: *À revoir* (To Review), *En cours* (In Progress), and *Maîtrisé* (Mastered).
- **Soft Deletes**: Safely archive concepts and restore them later via the Archive management system.

### 🤖 AI-Powered Question Generation
Leverage the power of the **Groq API** (Llama 3.3) to generate realistic interview questions based on your personal notes. 
- Get 5 tailored questions for any concept with one click.
- Integrated seamlessly via Laravel's Http facade with graceful error handling.

---
*** User&Password: [playza@test.com] / 12345678 ***

### 📊 Intelligence Dashboard
Get a high-level overview of your preparation progress with a glassmorphic dashboard visualizing your mastery across different domains.

---

## 🛠️ Tech Stack

- **Framework**: [Laravel 13](https://laravel.com)
- **Language**: PHP 8.3
- **Database**: MySQL
- **Frontend**: Blade + Tailwind CSS (Custom "Deep Dark" Glassmorphism design)
- **AI Integration**: [Groq API](https://groq.com)
- **Fonts**: Geist & JetBrains Mono
- **Icons**: Material Symbols Outlined

---

## 📐 Project Architecture

The application follows a strict hierarchical structure to ensure data isolation and logical organization:

```mermaid
graph TD
    User -->|has many| Domain
    Domain -->|has many| Concept
    Concept -->|has many| GeneratedQuestion
```

- **User**: Authentication and personal data isolation.
- **Domain**: High-level categories (e.g., "Laravel Backend").
- **Concept**: Specific topics within a domain (e.g., "Service Container").
- **GeneratedQuestion**: AI-generated technical questions linked to a concept.

---

## 🚀 Installation

### 1. Clone the repository
```bash
git clone https://github.com/UssMad/InterviewPrep.git
cd InterviewPrep
```

### 2. Install dependencies
```bash
composer install
npm install && npm run dev
```

### 3. Environment Configuration
Copy the example environment file and configure your database and API keys:
```bash
cp .env.example .env
php artisan key:generate
```

**Required .env keys:**
```env
DB_CONNECTION=mysql
DB_DATABASE=interview_prep
GROQ_API_KEY=your_groq_api_key_here
```

### 4. Database Setup
```bash
php artisan migrate --seed
```

---

## 🎨 UI/UX Philosophy

InterviewPrep features a **"Deep Dark"** aesthetic inspired by modern SaaS dashboards:
- **Glassmorphism**: Translucent cards with backdrop blur.
- **AI Accents**: Subtle gradients (#6750a4 to #cdc0e9) for AI-generated content.
- **Micro-animations**: Subtle hover effects and pulse animations for interactive elements.
- **Responsive**: Fully optimized for mobile and desktop workflows.

---

## 📜 License

This project is open-sourced software licensed under the [MIT license](LICENSE).
