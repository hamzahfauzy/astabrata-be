CREATE TABLE data_sources (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    name VARCHAR(100) NOT NULL,
    version_code VARCHAR(100) NOT NULL,

    file_name VARCHAR(255) DEFAULT NULL,

    source_type ENUM('FILE', 'URL') NOT NULL,
    source_url VARCHAR(2048) DEFAULT NULL,

    source_credentials TEXT DEFAULT NULL,

    -- Mapping field dari sumber data
    nik_key VARCHAR(100) NOT NULL,
    no_kk_key VARCHAR(100) NOT NULL,
    name_key VARCHAR(100) NOT NULL,
    region_key VARCHAR(100) NOT NULL,
    village_key VARCHAR(100) NOT NULL,
    address_key VARCHAR(100) NOT NULL,

    status ENUM('ACTIVE', 'INACTIVE')
        NOT NULL DEFAULT 'INACTIVE',

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_data_sources_status (status),
    INDEX idx_data_sources_type (source_type)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE data_source_runs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    data_source_id BIGINT UNSIGNED NOT NULL,

    status ENUM(
        'PENDING',
        'PROCESSING',
        'SUCCESS',
        'FAILED'
    ) NOT NULL DEFAULT 'PENDING',

    total_records INT UNSIGNED NOT NULL DEFAULT 0,
    success_records INT UNSIGNED NOT NULL DEFAULT 0,
    failed_records INT UNSIGNED NOT NULL DEFAULT 0,

    error_message TEXT DEFAULT NULL,

    started_at DATETIME DEFAULT NULL,
    completed_at DATETIME DEFAULT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_data_source_runs_source
        FOREIGN KEY (data_source_id)
        REFERENCES data_sources(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    INDEX idx_runs_source_status (data_source_id, status),
    INDEX idx_runs_created_at (created_at)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


CREATE TABLE data_source_items (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    data_source_run_id BIGINT UNSIGNED NOT NULL,

    nik VARCHAR(100) NOT NULL,
    no_kk VARCHAR(100) NOT NULL,
    name VARCHAR(255) NOT NULL,

    region_code VARCHAR(100) NOT NULL,
    village_code VARCHAR(100) NOT NULL,
    address TEXT NOT NULL,

    metadata JSON DEFAULT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
        ON UPDATE CURRENT_TIMESTAMP,

    CONSTRAINT fk_items_source_run
        FOREIGN KEY (data_source_run_id)
        REFERENCES data_source_runs(id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,

    UNIQUE KEY uq_run_nik (data_source_run_id, nik),

    INDEX idx_items_nik (nik),
    INDEX idx_items_no_kk (no_kk),
    INDEX idx_items_region_village (region_code, village_code)

) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

ALTER TABLE data_source_runs
    ADD COLUMN attempts TINYINT UNSIGNED NOT NULL DEFAULT 0,
    ADD COLUMN max_attempts TINYINT UNSIGNED NOT NULL DEFAULT 3,
    ADD COLUMN available_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    ADD COLUMN locked_at DATETIME DEFAULT NULL,
    ADD COLUMN locked_by VARCHAR(100) DEFAULT NULL,
    ADD COLUMN failed_at DATETIME DEFAULT NULL,
    ADD INDEX idx_queue (status, available_at);

ALTER TABLE data_source_runs
MODIFY status ENUM(
    'PENDING',
    'PROCESSING',
    'SUCCESS',
    'PARTIAL',
    'FAILED'
) NOT NULL DEFAULT 'PENDING';

ALTER TABLE data_sources
ADD COLUMN file_path VARCHAR(500) NULL
AFTER file_name;

ALTER TABLE data_sources
ADD COLUMN source_options JSON NULL
AFTER source_credentials;