CREATE DATABASE IF NOT EXISTS job_application_db;
USE job_application_db;

CREATE TABLE IF NOT EXISTS software_engineer_applications (
    applicant_id      INT(11)       NOT NULL AUTO_INCREMENT,
    first_name        VARCHAR(50)   NOT NULL,
    last_name         VARCHAR(50)   NOT NULL,
    email             VARCHAR(100)  NOT NULL UNIQUE,
    phone_number      VARCHAR(20)   NOT NULL,
    years_experience  INT(3)        NOT NULL DEFAULT 0,
    tech_stack        VARCHAR(255)  NOT NULL,
    portfolio_url     VARCHAR(255)  DEFAULT NULL,
    date_applied      TIMESTAMP     DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (applicant_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8;
