-- Create database schema for inventory consultation system

CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('consultor', 'administrador') DEFAULT 'consultor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    description TEXT
);

CREATE TABLE products (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    description TEXT,
    category_id INT,
    price DECIMAL(10,2),
    stock_quantity INT DEFAULT 0,
    location VARCHAR(100),
    image_url VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES categories(id)
);

CREATE TABLE reports (
    id INT AUTO_INCREMENT PRIMARY KEY,
    type VARCHAR(50) NOT NULL,
    data JSON,
    generated_by INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (generated_by) REFERENCES users(id)
);

-- Insert sample data
INSERT INTO users (username, password, role) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'administrador'), -- password: password
('consultor1', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'consultor'); -- password: password

INSERT INTO categories (name, description) VALUES
('Motor', 'Repuestos para motor de vehículos'),
('Suspensión', 'Componentes de suspensión y dirección'),
('Frenos', 'Sistema de frenos y componentes relacionados');

INSERT INTO products (name, description, category_id, price, stock_quantity, location) VALUES
('Filtro de Aceite', 'Filtro de aceite para motores de gasolina', 1, 15.99, 50, 'Almacén Principal'),
('Amortiguador Delantero', 'Amortiguador para suspensión delantera', 2, 89.99, 20, 'Sucursal Norte'),
('Pastillas de Freno', 'Juego de pastillas de freno delanteras', 3, 45.50, 30, 'Almacén Principal');