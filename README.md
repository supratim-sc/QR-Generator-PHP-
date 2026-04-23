# 🔳 QR Generator

[![Live Demo](https://img.shields.io/badge/Live%20Demo-Open%20App-success?style=for-the-badge&logo=google-chrome)](https://www.qr.iswpl.org/)
![GitHub stars](https://img.shields.io/github/stars/supratim-sc/QR-Generator-PHP-?style=for-the-badge)
![GitHub forks](https://img.shields.io/github/forks/supratim-sc/QR-Generator-PHP-?style=for-the-badge)
![GitHub issues](https://img.shields.io/github/issues/supratim-sc/QR-Generator-PHP-?style=for-the-badge)
![License](https://img.shields.io/github/license/supratim-sc/QR-Generator-PHP-?style=for-the-badge)
![PHP](https://img.shields.io/badge/PHP-Backend-blue?style=for-the-badge&logo=php)
![Status](https://img.shields.io/badge/Status-Active-success?style=for-the-badge)

---

A modern, smart **QR Code Generator** built using **PHP**, featuring automatic URL detection, favicon embedding, and a clean responsive UI.

---

## 🚀 Features

- 🔗 Generate QR codes from:
  - Website URLs  
  - Plain text  
- 🧠 Smart URL detection and normalization  
- 🌐 Automatic favicon overlay for websites  
- 🔄 Multiple API fallback system for reliability  
- 🎨 Modern responsive UI (Glassmorphism design)  
- 📥 One-click QR code download  
- ⚡ Fast and lightweight (no database required)

---

## 🛠️ Tech Stack

- **Backend:** PHP (Core logic, image processing)  
- **Frontend:** HTML5, CSS3  
- **Styling:** Custom CSS (Glassmorphism UI)  

### APIs Used:
- QR Server API (Primary)  
- Google Chart API (Fallback)  
- Google Favicon API  

---

## 📂 Project Structure

```
├── index.php        # Main input page (user enters data)
├── preview.php      # Displays generated QR and download option
├── generate.php     # Core QR generation logic (API + processing)
├── style.css        # Full UI styling
└── README.md        # Project documentation
```

---

## ⚙️ How to Run Locally

1. Install a local server:
   - XAMPP / LAMP / WAMP  

2. Place the project folder inside:
```
htdocs/
```

3. Start Apache server  

4. Open your browser and visit:
```
http://localhost/your-project-folder
```

---

## 🧠 How It Works

1. User enters text or a URL on `index.php`  
2. Data is sent to `preview.php`  
3. `generate.php` processes the request:
   - Detects whether input is a URL or plain text  
   - Normalizes URLs (adds `https://` if missing)  
   - Generates QR code using external APIs  
   - Applies fallback if primary API fails  
   - Fetches and overlays favicon (for websites)  
4. QR code is displayed and available for download  

---

## 🎯 Key Highlights

- ✔ Smart QR generation (not just static API call)  
- ✔ Robust fallback system for high reliability  
- ✔ Clean UI/UX with modern design principles  
- ✔ Efficient memory handling using PHP image functions  
- ✔ No database or heavy dependencies required  

---

## 📸 Future Enhancements

- 🎨 Custom QR colors  
- 🖼️ Upload custom logo inside QR  
- 💾 Save generated QR codes locally  
- 📊 QR usage analytics  
- 🌍 Convert to REST API / SaaS tool  

---

## 👨‍💻 Author

**Supratim Chakraborty**  
📞 +91 70035 05042  

---

## ⭐ Support

If you found this project useful, consider giving it a ⭐ on GitHub!
