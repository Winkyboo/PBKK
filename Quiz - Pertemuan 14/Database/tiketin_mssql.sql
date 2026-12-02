-- TIKETIN - Online Ticket Booking & Management System
-- Microsoft SQL Server (T-SQL) Schema DDL for VS Code MSSQL Extension (13 Tables)

IF DB_ID(N'TiketinDB') IS NULL
BEGIN
    CREATE DATABASE [TiketinDB];
END;
GO

USE [TiketinDB];
GO

IF OBJECT_ID(N'dbo.roles', N'U') IS NULL
CREATE TABLE dbo.roles (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    role_name VARCHAR(50) NOT NULL UNIQUE,
    description VARCHAR(255) NULL
);
GO

IF OBJECT_ID(N'dbo.users', N'U') IS NULL
CREATE TABLE dbo.users (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    role_id INT NOT NULL,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    phone VARCHAR(30) NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    reset_token VARCHAR(128) NULL,
    reset_expires_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    CONSTRAINT FK_users_role FOREIGN KEY (role_id) REFERENCES dbo.roles(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.event_categories', N'U') IS NULL
CREATE TABLE dbo.event_categories (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    category_name VARCHAR(100) NOT NULL UNIQUE,
    description VARCHAR(1000) NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL
);
GO

IF OBJECT_ID(N'dbo.events', N'U') IS NULL
CREATE TABLE dbo.events (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    organizer_id INT NOT NULL,
    category_id INT NOT NULL,
    event_name VARCHAR(180) NOT NULL,
    slug VARCHAR(200) NOT NULL UNIQUE,
    description VARCHAR(MAX) NULL,
    poster VARCHAR(255) NULL,
    event_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    venue VARCHAR(160) NOT NULL,
    address VARCHAR(500) NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'draft',
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    CONSTRAINT FK_events_organizer FOREIGN KEY (organizer_id) REFERENCES dbo.users(id) ON DELETE NO ACTION,
    CONSTRAINT FK_events_category FOREIGN KEY (category_id) REFERENCES dbo.event_categories(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.ticket_categories', N'U') IS NULL
CREATE TABLE dbo.ticket_categories (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    event_id INT NOT NULL,
    ticket_name VARCHAR(100) NOT NULL,
    price DECIMAL(12,2) NOT NULL DEFAULT 0,
    quota INT NOT NULL DEFAULT 0,
    reserved_qty INT NOT NULL DEFAULT 0,
    sold_qty INT NOT NULL DEFAULT 0,
    max_per_order INT NOT NULL DEFAULT 5,
    sale_start DATETIME NULL,
    sale_end DATETIME NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'active',
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    deleted_at DATETIME NULL,
    CONSTRAINT FK_ticket_categories_event FOREIGN KEY (event_id) REFERENCES dbo.events(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.bookings', N'U') IS NULL
CREATE TABLE dbo.bookings (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    booking_code VARCHAR(40) NOT NULL UNIQUE,
    user_id INT NOT NULL,
    event_id INT NOT NULL,
    booking_date DATETIME NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL DEFAULT 0,
    admin_fee DECIMAL(12,2) NOT NULL DEFAULT 0,
    discount DECIMAL(12,2) NOT NULL DEFAULT 0,
    total_amount DECIMAL(12,2) NOT NULL DEFAULT 0,
    status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    expired_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT FK_bookings_user FOREIGN KEY (user_id) REFERENCES dbo.users(id) ON DELETE NO ACTION,
    CONSTRAINT FK_bookings_event FOREIGN KEY (event_id) REFERENCES dbo.events(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.booking_items', N'U') IS NULL
CREATE TABLE dbo.booking_items (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    booking_id INT NOT NULL,
    ticket_category_id INT NOT NULL,
    quantity INT NOT NULL,
    unit_price DECIMAL(12,2) NOT NULL,
    subtotal DECIMAL(12,2) NOT NULL,
    attendee_notes VARCHAR(MAX) NULL,
    CONSTRAINT FK_booking_items_booking FOREIGN KEY (booking_id) REFERENCES dbo.bookings(id) ON DELETE NO ACTION,
    CONSTRAINT FK_booking_items_ticket FOREIGN KEY (ticket_category_id) REFERENCES dbo.ticket_categories(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.payments', N'U') IS NULL
CREATE TABLE dbo.payments (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    booking_id INT NOT NULL,
    payment_reference VARCHAR(80) NOT NULL UNIQUE,
    payment_method VARCHAR(50) NOT NULL,
    amount DECIMAL(12,2) NOT NULL,
    payment_status VARCHAR(20) NOT NULL DEFAULT 'Pending',
    paid_at DATETIME NULL,
    created_at DATETIME NULL,
    updated_at DATETIME NULL,
    CONSTRAINT FK_payments_booking FOREIGN KEY (booking_id) REFERENCES dbo.bookings(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.e_tickets', N'U') IS NULL
CREATE TABLE dbo.e_tickets (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    booking_item_id INT NOT NULL,
    ticket_code VARCHAR(45) NOT NULL UNIQUE,
    attendee_name VARCHAR(120) NOT NULL,
    attendee_email VARCHAR(150) NOT NULL,
    qr_token VARCHAR(128) NOT NULL UNIQUE,
    status VARCHAR(20) NOT NULL DEFAULT 'Valid',
    issued_at DATETIME NOT NULL,
    CONSTRAINT FK_etickets_booking_item FOREIGN KEY (booking_item_id) REFERENCES dbo.booking_items(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.check_ins', N'U') IS NULL
CREATE TABLE dbo.check_ins (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    e_ticket_id INT NOT NULL,
    officer_id INT NOT NULL,
    checkin_time DATETIME NOT NULL,
    status VARCHAR(20) NOT NULL DEFAULT 'success',
    notes VARCHAR(255) NULL,
    CONSTRAINT FK_checkins_ticket FOREIGN KEY (e_ticket_id) REFERENCES dbo.e_tickets(id) ON DELETE NO ACTION,
    CONSTRAINT FK_checkins_officer FOREIGN KEY (officer_id) REFERENCES dbo.users(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.payment_logs', N'U') IS NULL
CREATE TABLE dbo.payment_logs (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    payment_id INT NOT NULL,
    gateway_event_id VARCHAR(100) NOT NULL UNIQUE,
    payload VARCHAR(MAX) NOT NULL,
    signature_valid SMALLINT NOT NULL DEFAULT 0,
    processed_at DATETIME NOT NULL,
    CONSTRAINT FK_payment_logs_payment FOREIGN KEY (payment_id) REFERENCES dbo.payments(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.activity_logs', N'U') IS NULL
CREATE TABLE dbo.activity_logs (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    user_id INT NULL,
    activity VARCHAR(100) NOT NULL,
    description VARCHAR(1000) NULL,
    ip_address VARCHAR(45) NULL,
    created_at DATETIME NOT NULL,
    CONSTRAINT FK_activity_logs_user FOREIGN KEY (user_id) REFERENCES dbo.users(id) ON DELETE NO ACTION
);
GO

IF OBJECT_ID(N'dbo.event_officers', N'U') IS NULL
CREATE TABLE dbo.event_officers (
    id INT IDENTITY(1,1) NOT NULL PRIMARY KEY,
    event_id INT NOT NULL,
    officer_id INT NOT NULL,
    assigned_at DATETIME NOT NULL,
    CONSTRAINT UQ_event_officers_pair UNIQUE (event_id, officer_id),
    CONSTRAINT FK_event_officers_event FOREIGN KEY (event_id) REFERENCES dbo.events(id) ON DELETE NO ACTION,
    CONSTRAINT FK_event_officers_officer FOREIGN KEY (officer_id) REFERENCES dbo.users(id) ON DELETE NO ACTION
);
GO
