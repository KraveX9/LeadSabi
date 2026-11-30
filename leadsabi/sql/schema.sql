CREATE DATABASE IF NOT EXISTS leadsabi CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE leadsabi;

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    full_name VARCHAR(100) NOT NULL,
    business_name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) UNIQUE NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    whatsapp_number VARCHAR(20),
    meta_access_token TEXT,
    meta_phone_id VARCHAR(100),
    subscription_status ENUM('free', 'trial', 'pro') DEFAULT 'free',
    trial_ends_at DATETIME NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE IF NOT EXISTS leads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    client_name VARCHAR(100),
    client_phone VARCHAR(20) UNIQUE NOT NULL,
    budget_min INT DEFAULT 0,
    budget_max INT DEFAULT 0,
    location_interest VARCHAR(100),
    property_type VARCHAR(50),
    timeline VARCHAR(50),
    source VARCHAR(50) DEFAULT 'whatsapp',
    score INT DEFAULT 0,
    status ENUM('hot', 'warm', 'cold', 'junk') DEFAULT 'warm',
    qualification_step VARCHAR(50) DEFAULT 'greeting',
    last_message TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS conversations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    lead_id INT NOT NULL,
    user_id INT NOT NULL,
    channel VARCHAR(20) DEFAULT 'whatsapp',
    status ENUM('open', 'closed') DEFAULT 'open',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (lead_id) REFERENCES leads(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS messages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    conversation_id INT NOT NULL,
    sender ENUM('bot', 'client', 'agent') NOT NULL,
    message_text TEXT NOT NULL,
    intent_detected VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (conversation_id) REFERENCES conversations(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS subscriptions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    plan VARCHAR(50) NOT NULL,
    amount INT NOT NULL,
    status VARCHAR(20) DEFAULT 'pending',
    paystack_reference VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);