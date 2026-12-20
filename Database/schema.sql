-- ساختار دیتابیس سامانه مدیریت منوی دیجیتال
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE TABLE IF NOT EXISTS provinces (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(100) NOT NULL,
  slug VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_provinces_name (name),
  UNIQUE KEY uq_provinces_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS cities (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  province_id INT UNSIGNED NOT NULL,
  name VARCHAR(100) NOT NULL,
  PRIMARY KEY (id),
  UNIQUE KEY uq_city_province (province_id, name),
  KEY idx_cities_province (province_id),
  CONSTRAINT fk_cities_province FOREIGN KEY (province_id) REFERENCES provinces (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS templates (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  slug VARCHAR(80) NOT NULL,
  name VARCHAR(120) NOT NULL,
  tagline VARCHAR(255) DEFAULT NULL,
  category VARCHAR(40) DEFAULT NULL,
  layout VARCHAR(120) DEFAULT NULL,
  description TEXT,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_templates_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS restaurants (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(150) NOT NULL,
  slug VARCHAR(90) NOT NULL,
  cuisine VARCHAR(80) NOT NULL DEFAULT 'رستوران',
  phone VARCHAR(30) DEFAULT NULL,
  province_id INT UNSIGNED DEFAULT NULL,
  city_id INT UNSIGNED DEFAULT NULL,
  address VARCHAR(500) DEFAULT NULL,
  description TEXT,
  working_hours VARCHAR(150) DEFAULT NULL,
  instagram VARCHAR(100) DEFAULT NULL,
  logo VARCHAR(255) DEFAULT NULL,
  menu_bg VARCHAR(255) DEFAULT NULL,
  template_slug VARCHAR(80) NOT NULL DEFAULT 'minimal',
  theme_primary VARCHAR(7) DEFAULT NULL,
  theme_accent VARCHAR(7) DEFAULT NULL,
  theme_bg VARCHAR(7) DEFAULT NULL,
  theme_text VARCHAR(7) DEFAULT NULL,
  theme_font VARCHAR(20) DEFAULT NULL,
  theme_image_size VARCHAR(10) DEFAULT NULL,
  theme_product_layout VARCHAR(10) DEFAULT NULL,
  theme_category_style VARCHAR(10) DEFAULT NULL,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_restaurants_slug (slug),
  KEY idx_restaurants_city (city_id),
  KEY idx_restaurants_province (province_id),
  KEY idx_restaurants_featured (is_featured),
  CONSTRAINT fk_restaurants_province FOREIGN KEY (province_id) REFERENCES provinces (id) ON DELETE SET NULL,
  CONSTRAINT fk_restaurants_city FOREIGN KEY (city_id) REFERENCES cities (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS menus (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_id INT UNSIGNED NOT NULL,
  title VARCHAR(150) NOT NULL DEFAULT 'منوی اصلی',
  slug VARCHAR(90) NOT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_menus_slug (slug),
  UNIQUE KEY uq_menus_restaurant (restaurant_id),
  CONSTRAINT fk_menus_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  menu_id INT UNSIGNED NOT NULL,
  name VARCHAR(120) NOT NULL,
  description VARCHAR(500) DEFAULT NULL,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_categories_menu (menu_id),
  CONSTRAINT fk_categories_menu FOREIGN KEY (menu_id) REFERENCES menus (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS products (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  menu_id INT UNSIGNED NOT NULL,
  category_id INT UNSIGNED NOT NULL,
  name VARCHAR(180) NOT NULL,
  description TEXT,
  ingredients VARCHAR(700) DEFAULT NULL,
  price INT UNSIGNED NOT NULL DEFAULT 0,
  image VARCHAR(255) DEFAULT NULL,
  is_active TINYINT(1) NOT NULL DEFAULT 1,
  is_featured TINYINT(1) NOT NULL DEFAULT 0,
  sort_order INT NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_products_menu (menu_id),
  KEY idx_products_category (category_id),
  CONSTRAINT fk_products_menu FOREIGN KEY (menu_id) REFERENCES menus (id) ON DELETE CASCADE,
  CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(60) NOT NULL,
  password VARCHAR(255) NOT NULL,
  restaurant_id INT UNSIGNED DEFAULT NULL,
  role ENUM('super_admin','restaurant_admin') NOT NULL DEFAULT 'restaurant_admin',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  UNIQUE KEY uq_admins_username (username),
  KEY idx_admins_restaurant (restaurant_id),
  CONSTRAINT fk_admins_restaurant FOREIGN KEY (restaurant_id) REFERENCES restaurants (id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS order_requests (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  restaurant_name VARCHAR(150) NOT NULL,
  contact_name VARCHAR(120) NOT NULL,
  phone VARCHAR(30) NOT NULL,
  province_id INT UNSIGNED DEFAULT NULL,
  city_id INT UNSIGNED DEFAULT NULL,
  address VARCHAR(500) DEFAULT NULL,
  cuisine VARCHAR(80) DEFAULT NULL,
  working_hours VARCHAR(150) DEFAULT NULL,
  instagram VARCHAR(100) DEFAULT NULL,
  logo VARCHAR(255) DEFAULT NULL,
  menu_bg VARCHAR(255) DEFAULT NULL,
  menu_title VARCHAR(150) DEFAULT NULL,
  description TEXT,
  notes TEXT,
  template_slug VARCHAR(80) DEFAULT NULL,
  color_style VARCHAR(40) DEFAULT NULL,
  theme_font VARCHAR(20) DEFAULT NULL,
  theme_image_size VARCHAR(10) DEFAULT NULL,
  theme_product_layout VARCHAR(10) DEFAULT NULL,
  theme_category_style VARCHAR(10) DEFAULT NULL,
  status ENUM('new','contacted','done') NOT NULL DEFAULT 'new',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY idx_orders_status (status),
  CONSTRAINT fk_orders_province FOREIGN KEY (province_id) REFERENCES provinces (id) ON DELETE SET NULL,
  CONSTRAINT fk_orders_city FOREIGN KEY (city_id) REFERENCES cities (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

SET FOREIGN_KEY_CHECKS = 1;
