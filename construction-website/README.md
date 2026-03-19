# NJM Constructions Web Application

A full-stack PHP application for NJM Constructions, featuring a public website, admin dashboard, project management, and PDF quoting/invoicing.

## 🚀 Tech Stack
- **Backend**: PHP 8.2
- **Database**: MySQL 8.0
- **Frontend**: Bootstrap 5, HTML5, CSS3
- **PDF Generation**: Dompdf
- **Infrastructure**: Docker & Docker Compose

## 🛠️ How to Run

1.  **Start the Containers**:
    ```bash
    cd construction-website
    docker-compose up -d --build
    ```

2.  **Install Dependencies** (First run only):
    ```bash
    docker exec construction_app composer install
    ```
    *(Note: The agent has already performed this step)*

3.  **Access the Application**:
    - **Public Website**: [http://localhost:8080](http://localhost:8080)
    - **Admin Dashboard**: [http://localhost:8080/admin](http://localhost:8080/admin)
    - **phpMyAdmin**: [http://localhost:8081](http://localhost:8081)

## 🛑 How to Stop
To stop the application and remove the containers, run:
```bash
docker-compose down
```

## 🔐 Credentials

- **Admin Login**:
    - Username: `admin`
    - Password: `admin123` (or check `database/init.sql` for hash)

## 📒 Features

### Public Site
- **Home**: Landing page with services overview.
- **Services**: Dynamic list of services from DB.
- **Portfolio**: Projects showcase with images.
- **Contact**: Quote request form.

### Admin Dashboard
- **Services**: Add, edit, delete services.
- **Projects**: Upload project images and manage portfolio.
- **Quotes**:
    - View quote requests.
    - Create new quotes with line items.
    - Generate nice PDF quotes.
- **Invoices**:
    - Convert accepted quotes to invoices.
    - Generate PDF invoices.

## 📂 Project Structure
- `src/controllers`: PHP logic.
- `src/models`: Database interaction.
- `src/views`: HTML templates.
- `src/public`: Web root (css, js, uploads).
- `docker/`: Config files.
