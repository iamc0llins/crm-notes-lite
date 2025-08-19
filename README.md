# CRM Notes

**CRM Notes** is a lightweight WordPress plugin that provides a simple CRM-style system for storing and managing customer notes directly inside your WordPress admin.

It registers a custom post type **Customer Notes**, complete with meta fields for customer name, contact info, and note text. The notes are **admin-only**, hidden from the public frontend, and accessible only through the dashboard.

---

## ✨ Features

- Registers a custom post type: **Customer Notes**
- Adds meta fields for:
  - Customer Name
  - Contact Info
  - Note Text
- Admin-only (hidden from the frontend)
- Custom admin list table columns for Customer Name and Contact Info
- Removes “View” links to avoid broken frontend pages
- Perfect for internal CRM note-taking in WordPress

---

## 🚀 Installation

1. Download or clone this repository.
2. Upload the `crm-notes` folder to your WordPress `wp-content/plugins/` directory.
3. Go to **Plugins → Installed Plugins** in your WordPress admin.
4. Activate **CRM Notes**.

---

## 🛠 Usage

1. In your WordPress admin, go to **CRM Notes → Add New**.
2. Enter the **title** (optional, for your reference).
3. Fill in **Customer Name**, **Contact Info**, and **Note Text** in the meta fields.
4. Save the note.
5. Manage all notes from the **Customer Notes** admin list, with Customer Name and Contact Info displayed as columns.

---

## 🧑‍💻 Development

- Built using standard WordPress APIs.
- Uses `register_post_type`, custom meta boxes, and admin column filters.
- No frontend output, strictly admin-only.

---

## 🤝 Contributing

Pull requests and feature suggestions are welcome.
