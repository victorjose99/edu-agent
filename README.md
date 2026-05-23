## 🛠️ Installation & Setup

### 1. Prerequisites

Ensure you have the following installed on your machine:

- PHP >= 8.3
- Composer
- Laravel Framework >= 10.x
- Node.js & NPM
- API key from any AI provider

---

### 2. Install LarAgent Framework

Create a fresh Laravel project and install the LarAgent package:

```bash
composer require maestroerror/laragent
```

Publish the LarAgent configuration file:

```bash
php artisan vendor:publish --tag="laragent-config"
```

---

### 3. Configure Gemini API Key

Create an API key from Google Gemini AI Studio.

Add the key inside your `.env` file:

```env
GEMINI_API_KEY=your_gemini_api_key_here
```

If we are using openAI change the $model and $provider in  app\AiAgents\EduHelperAgent.php
---

### 4. Install Tailwind CSS

```bash
npm install -D tailwindcss postcss autoprefixer
```

---

### 5. Install Lucide Icons

Install Lucide icons for the UI:

```bash
npm install lucide
```

---

### 6. Configure Database & Run Migrations

Create a database and update your `.env` file:

```env
DB_DATABASE=your_database_name
DB_USERNAME=root
DB_PASSWORD=
```

Run migrations:

```bash
php artisan migrate
```

---

### 7. Run the Project

Open two terminals and run:

#### Terminal 1

```bash
npm run dev
```

#### Terminal 2

```bash
php artisan serve
```

---

### 8. Login Credentials

Use the following dummy credentials to access the application:

```text
Email: admin@gmail.com
Password: 123456
```

---

### 9. Application Ready 🚀

EduHelperAgent is now ready to use.