# 🤖 Sobi — AI Chatbot for Portfolio Websites / My Personal AI Chatbot

> A personal AI assistant that runs on your portfolio website and automatically answers visitors' questions about you, your skills, and your projects.

<img width="453" height="207" alt="image" src="https://github.com/user-attachments/assets/5ab4dd67-2856-44b4-b264-61a2684a798a" />


![PHP](https://img.shields.io/badge/PHP-8.x-777BB4?style=flat-square&logo=php&logoColor=white)
![JavaScript](https://img.shields.io/badge/JavaScript-ES6+-F7DF1E?style=flat-square&logo=javascript&logoColor=black)
![Gemini](https://img.shields.io/badge/Google-Gemini_2.5_Flash-8E75B2?style=flat-square&logo=googlegemini&logoColor=white)
![CSS3](https://img.shields.io/badge/CSS3-Responsive-1572B6?style=flat-square&logo=css3&logoColor=white)

---

## ✨ Features - What can Sobi do?

- 🧠 **AI-powered answers** via Google Gemini 2.5 Flash
- 💬 **Dynamic suggestion buttons** — the AI suggests relevant follow-up questions after every answer
- 🎨 **Purple dark theme** — elegant and modern
- 📱 **Fully responsive** — on small devices Sobi opens in fullscreen
- 🔒 **Secure** — the API key is never exposed in the frontend
- ⚡ **Typing animation** — shows when Sobi is typing
- 🌍 **Multilingual** — replies in the visitor's language
- 🚀 **Easy integration** — only 2 lines of HTML needed

---

## 📁 Project Structure

```
portfolio-chatbot/
├── chat.php        ← Backend: reads .env, sends the request to the Gemini API
├── chatbot.js      ← Frontend: widget logic, suggestions, animations
├── chatbot.css     ← Design: purple dark theme, fully responsive
├── index.html      ← Preview page for local testing
├── .env            ← 🔒 API key (NOT on GitHub!)
├── .gitignore      ← protects .env from GitHub
└── README.md
```

---

## 🚀 How It Works

```
Visitor types a question
        ↓
  chatbot.js (frontend)
        ↓
  chat.php (backend) ← API key safely hidden
        ↓
  Google Gemini API
        ↓
  { "reply": "...", "suggestions": ["...", "..."] }
        ↓
  Answer + new suggestion buttons appear
```

---

## 🎨 Preview

The **Sobi button** appears fixed at the bottom right of your website:

<img width="1522" height="752" alt="image" src="https://github.com/user-attachments/assets/693688aa-8a29-4dae-9925-df283b8a66ca" />



On click, the chat window opens:

<img width="456" height="627" alt="image" src="https://github.com/user-attachments/assets/5c16c365-4a3e-480a-bb7e-84dab9c9c1b5" />


<img width="456" height="627" alt="image" src="https://github.com/user-attachments/assets/25c56176-c13b-4086-84c5-1c337879c715" />


---

## 🔒 Security

| What | Where | Safe? |
|---|---|---|
| `chat.php` | GitHub & server | ✅ No key included |
| `chatbot.js` | GitHub & server | ✅ |
| `chatbot.css` | GitHub & server | ✅ |
| `.env` | Server only | ✅ Protected by `.gitignore` |

---

## 📦 Tech Stack

| Technology | Purpose |
|---|---|
| PHP 8.x | Backend, API communication |
| JavaScript (ES6+) | Chat widget, DOM manipulation |
| CSS3 | Design, animations, responsive |
| Google Gemini 2.5 Flash | AI answers & suggestions |

---

## 👤 Author

**Sobhan Haerizadeh**
Web Developer & Trainee IT Specialist for Application Development

[![GitHub](https://img.shields.io/badge/GitHub-SobhanHaerizadeh-181717?style=flat-square&logo=github)](https://github.com/SobhanHaerizadeh)
[![LinkedIn](https://img.shields.io/badge/LinkedIn-sobhanhaerizadeh-0A66C2?style=flat-square&logo=linkedin)](https://www.linkedin.com/in/sobhanhaerizadeh)
[![Website](https://img.shields.io/badge/Website-sobhanhaerizadeh.de-7c3aed?style=flat-square&logo=globe)](https://sobhanhaerizadeh.de)
[![Website](https://img.shields.io/badge/Website-sobhan.dev-7c3aed?style=flat-square&logo=globe)](https://sobhan.dev)

---