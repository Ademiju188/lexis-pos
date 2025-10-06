ALTER TABLE `site_settings` ADD `service_charge` DECIMAL(20, 2) NOT NULL AFTER `vat`;
ALTER TABLE `site_settings` ADD `payment_aggregator` VARCHAR(250) NULL DEFAULT NULL AFTER `selling_point`;

CREATE TABLE `vat_service_charges` (
    `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT , 
    `tracking_no` VARCHAR(250) NOT NULL , 
    `vat` DECIMAL(20, 2) NULL DEFAULT NULL , 
    `service_charge` DECIMAL(20, 2) NULL DEFAULT NULL , 
    `user_id` BIGINT NOT NULL , 
    `date` DATE NOT NULL ,
    `time` TIME NOT NULL , 
    PRIMARY KEY (`id`)
) ENGINE = InnoDB;

ALTER TABLE `site_settings` ADD `service_charge_type` VARCHAR(250) NOT NULL DEFAULT 'amount' AFTER `service_charge`;
ALTER TABLE `site_settings` ADD `consumer_tax` DECIMAL(20, 2) NOT NULL AFTER `vat`;
ALTER TABLE `vat_service_charges` ADD `service_type` VARCHAR(250) NOT NULL DEFAULT 'amount' AFTER `service_charge`;
ALTER TABLE `vat_service_charges` ADD `consumer_tax` DECIMAL(20, 2) NULL DEFAULT NULL AFTER `vat`;
ALTER TABLE `store` ADD `expires_at` DATE NULL DEFAULT NULL AFTER `file`;

UPDATE `site_settings` SET `payment_aggregator` = 'waiter' WHERE `payment_aggregator` IS NULL;


ALTER TABLE `vat_service_charges` ADD `type` ENUM('successful','debit','complementary') NOT NULL DEFAULT 'successful' AFTER `service_type`;


CREATE TABLE departments (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    link VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

ALTER TABLE `site_settings` ADD `department_name` VARCHAR(250) NULL DEFAULT NULL;


ALTER TABLE `departments` ADD `host` VARCHAR(250) NOT NULL DEFAULT 'localhost' AFTER `link`, ADD `username` VARCHAR(250) NOT NULL AFTER `host`, ADD `database` VARCHAR(250) NOT NULL AFTER `username`;
ALTER TABLE `departments` ADD `password` VARCHAR(250) NOT NULL AFTER `database`;
ALTER TABLE `departments` ADD `user_id` BIGINT NOT NULL AFTER `id`;

-- April 12 - 2025
ALTER TABLE `departments` ADD `store_update` TINYINT NOT NULL DEFAULT '0' AFTER `password`;



ALTER TABLE `store` ADD `barcode_image` TEXT NULL DEFAULT NULL;
ALTER TABLE `site_settings` ADD `waiter_price` TINYINT NOT NULL DEFAULT '0' AFTER `department_name`;
ALTER TABLE `site_settings` ADD `barcode` TINYINT NOT NULL DEFAULT '0' AFTER `waiter_price`;



-- May 11, 2025
ALTER TABLE `site_settings` ADD `happy_hour` INT NULL DEFAULT '0' AFTER `barcode`, ADD `hh_start_time` TIME NULL DEFAULT NULL AFTER `happy_hour`, ADD `hh_end_time` TIME NULL DEFAULT NULL AFTER `hh_start_time`;

ALTER TABLE `site_settings` ADD `hh_status` INT NOT NULL DEFAULT '0' AFTER `hh_end_time`;

ALTER TABLE `temp_transactions` CHANGE `qty_sold` `qty_sold` FLOAT(11) NULL DEFAULT NULL;
ALTER TABLE `transactions` CHANGE `qty_sold` `qty_sold` FLOAT(11) NULL DEFAULT NULL;


ALTER TABLE `store` CHANGE `re_order` `re_order` FLOAT(11) NULL DEFAULT NULL, CHANGE `stock_in` `stock_in` FLOAT(11) NULL DEFAULT NULL;
ALTER TABLE `store_inflow` CHANGE `qty` `qty` FLOAT(11) NULL DEFAULT NULL, CHANGE `before_qty` `before_qty` FLOAT(11) NULL DEFAULT '0', CHANGE `after_qty` `after_qty` FLOAT(11) NULL DEFAULT '0';
ALTER TABLE `store_outflow` CHANGE `qty` `qty` FLOAT(11) NULL DEFAULT NULL, CHANGE `before_qty` `before_qty` FLOAT(11) NULL DEFAULT '0', CHANGE `after_qty` `after_qty` FLOAT(11) NULL DEFAULT '0';



ALTER TABLE `site_settings` ADD `waiter_biometric` INT NOT NULL DEFAULT '0' AFTER `hh_status`;

ALTER TABLE `site_settings` ADD `premium_hour` INT NOT NULL DEFAULT '0' AFTER `waiter_biometric`, ADD `ph_start_time` TIME NULL DEFAULT NULL AFTER `premium_hour`, ADD `ph_end_time` TIME NULL DEFAULT NULL AFTER `ph_start_time`, ADD `ph_status` INT NOT NULL DEFAULT '0' AFTER `ph_end_time`;

