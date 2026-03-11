-- ============================================================
-- MySQL Stored Procedure: sp_approve_project
-- Run this after running `php artisan migrate`
-- ============================================================

DELIMITER $$

DROP PROCEDURE IF EXISTS sp_approve_project $$

CREATE PROCEDURE sp_approve_project(
    IN  p_project_id  BIGINT,
    IN  p_admin_id    BIGINT,
    OUT p_status      VARCHAR(20)
)
BEGIN
    DECLARE v_count INT DEFAULT 0;

    -- Error handler: roll back on any SQL error
    DECLARE EXIT HANDLER FOR SQLEXCEPTION
    BEGIN
        ROLLBACK;
        SET p_status = 'failure';
    END;

    START TRANSACTION;

    -- Check that the project exists and is still pending
    SELECT COUNT(*) INTO v_count
    FROM projects
    WHERE id = p_project_id AND status = 'pending';

    IF v_count = 0 THEN
        SET p_status = 'not_found_or_already_processed';
        ROLLBACK;
    ELSE
        -- 1. Update project status
        UPDATE projects
        SET status     = 'approved',
            updated_at = NOW()
        WHERE id = p_project_id;

        -- 2. Insert approval record
        INSERT INTO approvals (project_id, admin_id, action, created_at, updated_at)
        VALUES (p_project_id, p_admin_id, 'approved', NOW(), NOW());

        -- 3. Write audit log
        INSERT INTO audit_logs (user_id, project_id, action, description, created_at, updated_at)
        VALUES (p_admin_id, p_project_id, 'approved',
                CONCAT('Project #', p_project_id, ' approved by admin #', p_admin_id),
                NOW(), NOW());

        COMMIT;
        SET p_status = 'success';
    END IF;
END $$

DELIMITER ;

-- ============================================================
-- Usage in Laravel:
--   DB::statement("CALL sp_approve_project(?, ?, @status)", [$projectId, auth()->id()]);
--   $result = DB::select("SELECT @status AS status");
-- ============================================================
