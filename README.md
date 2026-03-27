# Buzzkill – Pest Control Management System

## Overview
Buzzkill is a full-featured web-based management system designed for pest control businesses. It streamlines operations such as customer management, property tracking, job scheduling, subscriptions, payments, and file handling.

Built with a backend-focused architecture using PHP, MySQL, and JSON-RPC, the system is designed for scalability, modularity, and real-world business workflows.

---

## Tech Stack
- PHP
- MySQL
- JSON-RPC Architecture
- JavaScript
- HTML/CSS
- Bootstrap

---

## Project Structure
```
buzzkill-system/
├── buzzkill-appback   # Backend logic (API, business rules, DB handling)
├── buzzkill-appfront  # Application interface and modules
```

---

## Core Features

### Administration
- User & Role Management
- Group-based access control
- Service and subscription setup
- Chemical and zone configuration

### Customer Management
- Customer profiles with contact details
- Address, notes, and communication records
- Property linking and management

### Property Management
- Property records linked to customers
- Contacts and notes per property
- File/document management

### Job Management
- Job scheduling and assignment
- Status tracking (Overdue, Due, Assigned, Completed)
- Chemical usage tracking
- PDF job reports

### Subscription System
- Recurring service subscriptions
- Service-to-customer linking
- Pricing and billing support

### Payment Integration
- Customer payment records
- Default payment handling

### File System
- Upload and manage documents for customers and properties
- Folder organization

### Map Routing
- View optimized route for assigned jobs

---

## System Workflow
1. Setup administration (users, services, zones)
2. Add customers and properties
3. Assign subscriptions
4. Create and manage jobs
5. Track job completion and reports

---

## Screenshots

### Customer Management
![Customer](screenshots/customer-view.png)

### Job Management
![Jobs](screenshots/jobs-view.png)

### Job Transaction
![Transaction](screenshots/jobs-transaction.png)

### Reports
![Reports](screenshots/reports-view.png)

---

## Highlights
- Full business workflow system (ERP-like)
- Backend-driven architecture using JSON-RPC
- Modular and scalable design
- Real-world production use case

---

## Note
This repository contains a simplified and sanitized version of a production system. Sensitive data, credentials, and proprietary logic have been removed.

---

## Author
Ian M. Juario