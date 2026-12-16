CREATE TABLE candidates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    data_source_item_id BIGINT UNSIGNED NULL,

    nik VARCHAR(16) NOT NULL,
    no_kk VARCHAR(16) NULL,

    name VARCHAR(150) NOT NULL,

    village_code VARCHAR(20) NULL,
    village_name VARCHAR(150) NULL,

    region_code VARCHAR(20) NULL,
    region_name VARCHAR(150) NULL,
    address TEXT NULL,

    metadata JSON NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uk_candidates_nik (nik),

    INDEX idx_candidates_no_kk (no_kk),
    INDEX idx_candidates_village_code (village_code),
    INDEX idx_candidates_region_code (region_code),
    INDEX idx_candidates_data_source_item (data_source_item_id)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4;

CREATE TABLE candidate_instruments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    candidate_id BIGINT UNSIGNED NOT NULL,

    code VARCHAR(50) NOT NULL,

    form_data JSON NULL,
    result JSON NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'draft',

    eligible_next_stage BOOLEAN NOT NULL DEFAULT FALSE,
    attachment_url VARCHAR(2048) DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_by BIGINT UNSIGNED NULL,

    CONSTRAINT fk_candidate_instruments_candidate
        FOREIGN KEY (candidate_id)
        REFERENCES candidates(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_candidate_instruments_code (code),
    INDEX idx_candidate_instruments_status (status),
    INDEX idx_candidate_instruments_created_by (created_by)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4;

CREATE TABLE candidate_instrument_attachments (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    instrument_id BIGINT UNSIGNED NOT NULL,
    code VARCHAR(50) NOT NULL,
    attachment_url VARCHAR(2048) DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    created_by BIGINT UNSIGNED NULL,

    CONSTRAINT fk_candidate_instrument_attachments_instrument
        FOREIGN KEY (instrument_id)
        REFERENCES candidate_instruments(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE,

    INDEX idx_candidate_instrument_attachments_code (code),
    INDEX idx_candidate_instrument_attachments_created_by (created_by)
) ENGINE=InnoDB
  DEFAULT CHARSET=utf8mb4;

CREATE TABLE submissions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    code VARCHAR(50) NOT NULL,

    instance_creator BIGINT UNSIGNED NOT NULL,
    instance_target BIGINT UNSIGNED NOT NULL,

    letter_number VARCHAR(100) NOT NULL,
    letter_date DATE NOT NULL,

    status VARCHAR(30) NOT NULL DEFAULT 'draft',

    attachment_url VARCHAR(2048) DEFAULT NULL,

    submitted_at DATETIME NULL,
    received_at DATETIME NULL,
    verified_at DATETIME NULL,

    notes TEXT NULL,

    created_by BIGINT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at DATETIME NULL,

    INDEX idx_submission_creator (instance_creator),
    INDEX idx_submission_target (instance_target),
    INDEX idx_submission_status (status)
);

CREATE TABLE submission_candidates (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,

    submission_id BIGINT UNSIGNED NOT NULL,
    candidate_id BIGINT UNSIGNED NOT NULL,

    administrative_status VARCHAR(30) NULL,
    notes TEXT NULL,

    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_submission_candidate (
        submission_id,
        candidate_id
    ),

    INDEX idx_candidate (candidate_id)
);