USE pacelab;

CREATE TABLE IF NOT EXISTS users (
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    email           VARCHAR(190) NOT NULL UNIQUE,
    password_hash   VARCHAR(255) NOT NULL,
    user_name       VARCHAR(80) NOT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS activities(
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id             INT UNSIGNED NOT NULL,
    sport               ENUM('run', 'ride') NOT NULL,
    title               VARCHAR(100) NULL,
    activity_date       DATE NOT NULL,
    duration_seconds    INT UNSIGNED NOT NULL,
    distance_km         DECIMAL(6,2) NOT NULL,
    elevation_gain_m    INT UNSIGNED NULL,
    start_time          TIME NULL,
    latitude            DECIMAL(8,6) NULL,
    longitude           DECIMAL(9,6) NULL,
    avg_heart_rate      TINYINT UNSIGNED NULL,
    max_heart_rate      TINYINT UNSIGNED NULL,
    perceived_effort    TINYINT UNSIGNED NULL,
    notes               TEXT NULL,
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_activity_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    INDEX idx_user_date (user_id, activity_date)
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS goals(
    id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id         INT UNSIGNED NOT NULL,
    title           VARCHAR(150) NOT NULL,
    sport           ENUM('run', 'ride', 'any') NOT NULL,
    goal_type       ENUM('distance', 'duration', 'activity_count') NOT NULL,
    target_value    DECIMAL(10, 2) NOT NULL,
    start_date      DATE NOT NULL,
    end_date        DATE NOT NULL,
    created_at      DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_goals_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS user_profiles(
    user_id             INT UNSIGNED PRIMARY KEY,
    date_of_birth       DATE NULL,
    height_cm           SMALLINT UNSIGNED NULL,
    max_heart_rate      TINYINT UNSIGNED NULL,
    preferred_units     ENUM('metric', 'imperial') NOT NULL DEFAULT 'metric',
    home_city           VARCHAR(100) NULL,
    home_latitude       DECIMAL(8,6) NULL,
    home_longitude     DECIMAL(9,6) NULL,
    timezone            VARCHAR(50) NOT NULL DEFAULT 'Asia/Colombo',

    CONSTRAINT fk_user_profiles_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


CREATE TABLE IF NOT EXISTS body_metrics(
    id                  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id             INT UNSIGNED NOT NULL,
    measured_on         DATE NOT NULL,
    weight_kg           DECIMAL(5, 2) NULL,
    resting_heart_rate  TINYINT UNSIGNED NULL,
    created_at          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_body_metrics_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,
    
    UNIQUE KEY uq_user_day (user_id, measured_on)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci; 


CREATE TABLE IF NOT EXISTS activity_weather(
    activity_id         INT UNSIGNED PRIMARY KEY,
    status              ENUM('pending', 'ok', 'failed') NOT NULL DEFAULT 'pending',
    temperature_c       DECIMAL(4,1) NULL,
    apparent_temp_c     DECIMAL(4,1) NULL,
    humidity_pct        TINYINT UNSIGNED NULL,
    precipitation_mm    DECIMAL(5,1) NULL,
    wind_speed_kmh       DECIMAL(5,1) NULL,
    cloud_cover_pct     TINYINT UNSIGNED NULL,
    weather_code        SMALLINT UNSIGNED NULL,
    source              VARCHAR(20) NULL,
    fetched_at          DATETIME NULL,
    
    CONSTRAINT fk_activity_weather_activity
        FOREIGN KEY (activity_id)
        REFERENCES activities(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;