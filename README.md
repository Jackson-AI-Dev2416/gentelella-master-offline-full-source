# Gentelella Offline Corporate ERP Framework

This project is a 100% self-contained, offline-optimized PHP modular framework refactored from the Gentelella admin template. It is designed to run in highly secure corporate environments with **zero internet access and zero external CDN dependencies**.

---

## 🛠️ Prerequisites & Environmental Context
- **OS**: Windows 11 (PowerShell / CMD)
- **Local Dev Path**: `E:\Work\ForCompany\260608\gentelella-master\company-erp`
- **Backend Environment**: PHP 8.1+ CLI available locally.
- *No MySQL, Composer, Node.js, or active network interface required to run the UI reference framework.*

---

## 🏃‍♂️ 1. Local PHP Server Configuration (Offline Dev)

To spin up the local lightweight development server, open your terminal (PowerShell / CMD) and execute the specialized commands below.

### 💻 PowerShell (Recommended)
```powershell
cd E:\Work\ForCompany\260608\gentelella-master\company-erp; php -S 127.0.0.1:8000 -t .

💻 Standard Windows CMD

cd /d E:\Work\ForCompany\260608\gentelella-master\company-erp && php -S 127.0.0.1:8000 -t .

🌐 2. Dynamic Router Setup (Optional)
If you prefer cleaner, non-extension production URLs (e.g., http://127.0.0.1:8000/dashboard instead of explicit /pages/index.php), initialize a router.php in the root folder with the following payload:

<?php
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if ($path === '/' || $path === '') {
    require __DIR__ . '/pages/index.php';
    return true;
}
$file = __DIR__ . $path;
if (is_file($file)) return false;
if (is_file(__DIR__ . '/pages' . $path . '.php')) {
    require __DIR__ . '/pages' . $path . '.php';
    return true;
}
http_response_code(404);
echo '404 - Not Found';
return true;

Execute with Router Enabled:

php -S 127.0.0.1:8000 -t . router.php

📂 3. Architectural File Mapping
The legacy flat static HTML structure has been thoroughly decoupled into a core backend layout wrapper:

company-erp/
├── config/
│   └── database.php       # Core MySQL PDO Configuration placeholder
├── includes/
│   ├── header.php         # Universal HTML Head, CSS assets, active session controls
│   ├── sidebar.php        # Navigation menu control matrices
│   └── footer.php         # Shared footer markup and local JavaScript asset loaders
└── pages/
    ├── index.php          # Main high-density analytical dashboard
    ├── form.php           # Validated data entry forms and input layouts
    ├── tables_dynamic.php # Server-side ready dynamic data grid references
    └── echarts.php        # Interactive analytical canvas visualizations

💻 4. Active Development UI Reference Map
Navigate using these direct local loops while your offline server is running:

Target Component Interface,Exact Browser Reference URL
Main Corporate Dashboard,http://127.0.0.1:8000/pages/index.php
Universal Component Base,http://127.0.0.1:8000/pages/general_elements.php
Data Intake Forms,http://127.0.0.1:8000/pages/form.php
Data Tables / Grids,http://127.0.0.1:8000/pages/tables_dynamic.php
ECharts Visual Engines,http://127.0.0.1:8000/pages/echarts.php
Component Isolated Sandbox,http://127.0.0.1:8000/pages/playground.php


📐 5. Component Extraction Workflow (Two-Pane Coding)
Keep this project open in your web browser (Tab A) while engineering your live enterprise application (Tab B).

Open the matching reference template within company-erp/pages/.

Extract the contextual HTML infrastructure located exclusively between the system includes:

<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>

<main id="main-content">
    <div class="page-wrapper">
        </div>
</main>
<?php include '../includes/footer.php'; ?>

Insert the markup payload into your live production file, then replace the static text layers with reactive backend database variables (e.g., <?= htmlspecialchars($row['data_field']) ?>).