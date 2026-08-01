# Smart Traffic Monitoring System Using IoT

Final Year Project (FYP) — Bachelor of Computer Science (Hons.) Computer Networks, Universiti Teknologi MARA (UiTM)

## Overview
A full-stack IoT traffic monitoring system that combines embedded hardware, an object-detection dataset, and a web-based control platform to manage traffic signals at two road junctions — adjusting signal states based on real-time vehicle density and providing manual override controls through a role-based web dashboard.

## System Components (verified from project files)

### 1. Hardware (Raspberry Pi Pico W — MicroPython)
- `hardware/Density.py` — Reads two IR sensors per junction to detect vehicle density, sets traffic light states (`red_pin`, `yellow_pin`, `green_pin`) accordingly, connects to Wi-Fi, and sends junction density/state data to the backend via HTTP POST (`urequests`).
- `hardware/Emergency_vehicles.py` — Runs a lightweight HTTP server directly on the Pico W (`socket` module) that listens for `GET /control?junction=...&light=...` requests and switches the specified junction's light, enabling remote/manual signal override.

### 2. Object Detection Dataset
- `DATA/training` and `DATA/testing` folders (Edge Impulse-format image ingestion, with `info.labels` and `bounding_boxes.labels` files) contain labeled images with two bounding-box classes: **`car`** and **`ambulance`** — used to train an object detection model to distinguish emergency vehicles from regular traffic.

### 3. Backend (PHP + MySQL)
- `config.php` — MySQL database connection.
- `login_form.php` / `register_form.php` / `logout.php` — session-based user authentication (passwords hashed with MD5), with role types (admin / driver / staff).
- `admin_page.php` / `admin_control.php` / `userdb.php` — admin dashboard: manage users, view/control the system.
- `driver_page.php` / `staff_page.php` — role-specific views, session-protected.
- `store_data.php` — receives junction density/state data (`INSERT INTO junction_data`) from the Pico W and displays a live traffic data table (`SELECT ... FROM junction_data`).
- `control_traffic.php` / `traffic_control.php` — send HTTP requests from the web dashboard to the Pico W's IP to manually control specific junction lights.

### 4. Database (MySQL)
- `junction_data.sql` — stores junction density readings and traffic light states with timestamps.
- `user_form.sql` — stores registered users (name, email, hashed password, role).
- `if0_36883862_traffic_data.sql` — additional traffic data table export.

### 5. Frontend
- `index.html`, `css/style.css` — landing page and shared styling for the web dashboards.

## Tech Stack
| Layer | Technology |
|---|---|
| Microcontroller | Raspberry Pi Pico W (MicroPython) |
| Object Detection Dataset | Edge Impulse image ingestion format (car / ambulance classes) |
| Backend | PHP, MySQL |
| Frontend | HTML, CSS |

## Repository Structure
```
├── hardware/           MicroPython scripts running on the Raspberry Pi Pico W
│   ├── Density.py
│   └── Emergency_vehicles.py
├── backend/            PHP server logic
│   ├── config.php
│   ├── login_form.php / register_form.php / logout.php
│   ├── admin_page.php / admin_control.php / userdb.php
│   ├── driver_page.php / staff_page.php
│   ├── store_data.php
│   └── control_traffic.php / traffic_control.php
├── database/           MySQL schema exports
│   ├── junction_data.sql
│   ├── user_form.sql
│   └── if0_36883862_traffic_data.sql
├── frontend/
│   ├── index.html
│   └── css/style.css
└── docs/
    └── traffic_image.jpg
```

> **Security note:** Wi-Fi credentials and database passwords in this repo are placeholders (`YOUR_WIFI_SSID`, `YOUR_WIFI_PASSWORD`, empty DB password strings). Replace with your own values before deploying — never commit real credentials.

## Author
Wan Aisyarifatul Nor Binti Wan Aziz
