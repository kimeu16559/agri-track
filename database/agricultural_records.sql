CREATE DATABASE IF NOT EXISTS agricultural_records
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE agricultural_records;

CREATE TABLE IF NOT EXISTS farm_records (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    farm_name VARCHAR(100) NOT NULL,
    farmer_name VARCHAR(100) NOT NULL,
    farm_location VARCHAR(150) NOT NULL,
    plot_name VARCHAR(60) NULL,
    record_type ENUM(
      'Planting','Harvesting','Irrigation','Fertilizer application',
      'Pest control','Land preparation','Other'
    ) NOT NULL,
    crop_name VARCHAR(100) NOT NULL,
    activity_date DATE NOT NULL,
    quantity DECIMAL(12,2) NULL,
    unit ENUM('kg','tonnes','litres','bags','acres','units') NOT NULL DEFAULT 'kg',
    description VARCHAR(1000) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_activity_date (activity_date),
    INDEX idx_record_type (record_type),
    INDEX idx_crop_name (crop_name),
    INDEX idx_farm_name (farm_name)
) ENGINE=InnoDB;
