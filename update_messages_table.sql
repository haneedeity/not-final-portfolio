-- Update messages table to add parent_id column for threaded conversations
USE dentalclinic;

-- Add parent_id column if it doesn't exist
ALTER TABLE messages 
ADD COLUMN IF NOT EXISTS parent_id INT NULL DEFAULT NULL;

-- Add related_to column if it doesn't exist
ALTER TABLE messages 
ADD COLUMN IF NOT EXISTS related_to VARCHAR(50) DEFAULT NULL;

-- Add related_id column if it doesn't exist
ALTER TABLE messages 
ADD COLUMN IF NOT EXISTS related_id INT NULL DEFAULT NULL;

-- Add index on parent_id if it doesn't exist
ALTER TABLE messages 
ADD INDEX IF NOT EXISTS parent_id (parent_id); 