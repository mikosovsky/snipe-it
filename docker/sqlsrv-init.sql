IF DB_ID(N'snipeit') IS NULL
BEGIN
    CREATE DATABASE [snipeit];
END
GO

IF NOT EXISTS (SELECT 1 FROM sys.sql_logins WHERE name = N'snipeit')
BEGIN
    CREATE LOGIN [snipeit] WITH PASSWORD = N'Change_me_sqlsrv_12345!', CHECK_POLICY = OFF;
END
GO

USE [snipeit];
GO

IF NOT EXISTS (SELECT 1 FROM sys.database_principals WHERE name = N'snipeit')
BEGIN
    CREATE USER [snipeit] FOR LOGIN [snipeit];
END
GO

ALTER ROLE db_owner ADD MEMBER [snipeit];
GO
