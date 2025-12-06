-- Create database test_db
CREATE DATABASE test_db
    WITH
    OWNER = postgres
    ENCODING = 'UTF8'
    CONNECTION LIMIT = -1;

COMMENT ON DATABASE test_db IS 'Database untuk project Flat Able';
