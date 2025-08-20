# 🍽️ SmartResto – Intelligent Restaurant Management System

> 🚀 A full-stack web application for smart restaurant management.  
> Built with **Laravel (Backend)** + **React + TypeScript (Frontend)**.  
> Features include **QR menu, order management, cashier module, PDF invoices, statistics dashboard, and role-based access control**.

---

## ✨ Features

✅ Secure authentication with **Laravel Sanctum**  
✅ **Role-based access control** (Admin, Cashier, Waiter, Delivery) with Spatie Permissions  
✅ **QR Code Menu** – scan and view menu instantly  
✅ **Order management** – dine-in, take-away, or delivery  
✅ **Cashier module** – generate and download PDF invoices  
✅ **Statistics dashboard** – powered by Chart.js  
✅ **Responsive UI** with TailwindCSS / Ant Design  
✅ RESTful API for frontend–backend communication  

---

## 🛠️ Tech Stack

**Frontend:**  
- ⚛️ React + TypeScript  
- 🎨 TailwindCSS / Ant Design  
- 📊 Chart.js / Recharts  
- 🔗 Axios, Redux Toolkit  

**Backend:**  
- 🖥️ Laravel 11  
- 🔑 Sanctum (API authentication)  
- 🔒 Spatie Laravel Permission  
- 🧾 DomPDF (PDF generation)  
- 📱 Simple QRCode (Menu QR)  

**Database:**  
- 🗄️ MySQL  

---

## 📂 Project Structure

```plaintext
smartresto/
│── backend/ # Laravel 11 API
│   ├── app/
│   ├── routes/
│   ├── config/
│   └── ...
│── frontend/ # React + TypeScript
│   ├── src/
│   │   ├── components/
│   │   ├── pages/
│   │   ├── store/
│   │   └── ...
│   └── public/
└── README.md 
```

---

## ⚡ Installation & Setup
    🔹 Clone the project
        git clone https://github.com/username/smartresto.git
        cd smartresto
    
    🔹 **Backend (Laravel)**
        cd backend
        composer install
        cp .env.example .env
        php artisan key:generate
        php artisan migrate --seed
        php artisan serve
    
    🔹 **Frontend (React + TS)**
        cd frontend
        npm install
        npm run dev
    
    🔑 **Demo Accounts (Example)**
      Role       ||  Email                    || Password
    - - - - - - - - - - - - - - - - - - - - - - - - - -
        Admin    || 	admin@smartresto.com	  || password
        Serveur  || 	serveur@smartresto.com	|| password
        Caissier ||  	caissier@smartresto.com	|| password
        Cuisine  || 	cuisine@smartresto.com	|| password
        Livreur  || 	livreur@smartresto.com	|| password
---
![SmartResto Logo](./frontend//src/assets/logo.png)
---
## 📊 ERD – Database Model
![class diagramme](./frontend/src/assets/cd.svg)
---
## 🚀 Future Improvements
💳 Online payments (Stripe / PayPal)
🤖 AI-powered sales prediction
📲 Mobile app version (React Native)
---
## 👨‍💻 Authors
Ashraf Kaâ-ouarda – Full Stack Developer
---
## ⭐ Support
If you like this project, don’t forget to star ⭐ the repo!
Your support helps make SmartResto even better.
