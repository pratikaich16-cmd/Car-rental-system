
<?php

class mydb
{
    function openConn()
    {
        return new mysqli("localhost", "root", "", "easy_car_rental");
    }

 
    function insertAdmin($conn, $data)
    {
        $sql = "INSERT INTO admin
                (fullname, email, phone, address, adminid, department, position, username, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param(
            "sssssssss",
            $data["fullname"],
            $data["email"],
            $data["phone"],
            $data["address"],
            $data["adminid"],
            $data["department"],
            $data["position"],
            $data["username"],
            $data["password"]
        );

        $result = $stmt->execute();
        $stmt->close();

        return $result;
    }

    
    function checkDuplicateAdmin($conn, $email, $username, $adminid, $excludeID = 0)
    {
        $sql = "SELECT email, username, adminid
                FROM admin
                WHERE (email = ? OR username = ? OR adminid = ?)
                AND id != ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("sssi", $email, $username, $adminid, $excludeID);
        $stmt->execute();

        $result = $stmt->get_result();

        $duplicates = [
            "email" => false,
            "username" => false,
            "adminid" => false
        ];

        while ($row = $result->fetch_assoc()) {
            if ($row["email"] === $email) {
                $duplicates["email"] = true;
            }

            if ($row["username"] === $username) {
                $duplicates["username"] = true;
            }

            if ($row["adminid"] === $adminid) {
                $duplicates["adminid"] = true;
            }
        }

        $stmt->close();

        return $duplicates;
    }


    function checkAdminLogin($conn, $email, $password)
    {
        $sql = "SELECT * FROM admin WHERE email = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("s", $email);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        $stmt->close();

        if ($admin && password_verify($password, $admin["password"])) {
            return $admin;
        }

        return false;
    }

    
    function getAllAdmins($conn)
    {
        return $conn->query("SELECT * FROM admin ORDER BY id DESC");
    }

    
    function getAdminByID($conn, $id)
    {
        $sql = "SELECT * FROM admin WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);
        $stmt->execute();

        $result = $stmt->get_result();
        $admin = $result->fetch_assoc();

        $stmt->close();

        return $admin;
    }

    
    function searchAdmin($conn, $search)
    {
        $sql = "SELECT * FROM admin
                WHERE adminid = ?
                OR email = ?
                OR fullname LIKE ?
                OR username = ?
                ORDER BY id DESC";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $keyword = "%" . $search . "%";

        $stmt->bind_param("ssss", $search, $search, $keyword, $search);
        $stmt->execute();

        $result = $stmt->get_result();
        $stmt->close();

        return $result;
    }

    
    function updateAdminByID($conn, $id, $data)
    {
        $duplicates = $this->checkDuplicateAdmin(
            $conn,
            $data["email"],
            $data["username"],
            $data["adminid"],
            $id
        );

        if ($duplicates === false) {
            return [
                "success" => false,
                "duplicates" => []
            ];
        }

        if (
            $duplicates["email"] ||
            $duplicates["username"] ||
            $duplicates["adminid"]
        ) {
            return [
                "success" => false,
                "duplicates" => $duplicates
            ];
        }

        $sql = "UPDATE admin SET
                fullname = ?,
                email = ?,
                phone = ?,
                address = ?,
                adminid = ?,
                department = ?,
                position = ?,
                username = ?
                WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return [
                "success" => false,
                "duplicates" => []
            ];
        }

        $stmt->bind_param(
            "ssssssssi",
            $data["fullname"],
            $data["email"],
            $data["phone"],
            $data["address"],
            $data["adminid"],
            $data["department"],
            $data["position"],
            $data["username"],
            $id
        );

        $success = $stmt->execute();
        $stmt->close();

        return [
            "success" => $success,
            "duplicates" => []
        ];
    }

    
    function updateAdminPassword($conn, $id, $password)
    {
        $sql = "UPDATE admin SET password = ? WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("si", $password, $id);

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    
    function deleteAdminByID($conn, $id)
    {
        $sql = "DELETE FROM admin WHERE id = ?";

        $stmt = $conn->prepare($sql);

        if (!$stmt) {
            return false;
        }

        $stmt->bind_param("i", $id);

        $result = $stmt->execute();

        $stmt->close();

        return $result;
    }

    
    function closeConn($conn)
    {
        $conn->close();
    }
}

?>
