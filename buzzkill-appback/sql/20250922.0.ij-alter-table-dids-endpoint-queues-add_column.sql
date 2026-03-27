ALTER TABLE dids
ADD COLUMN destination_type VARCHAR(64) NULL,
ADD COLUMN destination_id INT NULL;

ALTER TABLE endpoint
ADD COLUMN destination_type VARCHAR(64) NULL,
ADD COLUMN destination_id INT NULL;

ALTER TABLE queues
ADD COLUMN destination_type VARCHAR(64) NULL,
ADD COLUMN destination_id INT NULL;