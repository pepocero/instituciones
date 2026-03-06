<?php

// List Users
function list_users() {
    $link = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DATABASE);

    if (!$link) {
        return false;
    }

    $query = "SELECT id, username FROM " . USERS_TABLE . " order by id DESC";

    $result = mysqli_query($link, $query);

    if ($result) {
        $users = array();
        while ($row = mysqli_fetch_assoc($result)) {
            $users[] = $row;
        }

        mysqli_free_result($result);
        mysqli_close($link);

        return $users;
    } else {
        mysqli_close($link);
        return false;
    }
}

// Delete User
function delete_user($user_id, $username) 
{
    $link = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DATABASE);

    if (!$link) {
        return false; // Handle database connection error.
    }

    // Check the number of users before attempting deletion.
    $count_query = "SELECT COUNT(*) as user_count FROM " . USERS_TABLE;
    $count_result = mysqli_query($link, $count_query);

    if ($count_result) 
	{
        $row = mysqli_fetch_assoc($count_result);
        $user_count = (int)$row['user_count'];

        // If there's only one user, don't allow deletion.
        if ($user_count <= 1) 
		{
            mysqli_close($link);
            return false;
        }
		
		$escuser = mysqli_real_escape_string($link, $username);
        $dq = "DELETE FROM ".USERS_TABLE." WHERE `id` = ".intval($user_id)." AND `username` = '".$escuser."'";
        $dr = mysqli_query($link, $dq);

        if ($dr) {
            mysqli_close($link);
            return true;
        }
    }

    mysqli_close($link);
    return false;
}

// Edit User
function update_user_password($user_id, $username, $new_password) 
{
    $link = mysqli_connect(DB_HOST, DB_USERNAME, DB_PASSWORD, DATABASE);

    if (!$link) {
        return false; // Handle database connection error.
    }

    // Check if the user exists by querying their ID.
    $user_id = intval($user_id);
    $user_check_query = "SELECT id FROM " . USERS_TABLE . " WHERE id = $user_id";
    $user_check_result = mysqli_query($link, $user_check_query);

    if ($user_check_result && mysqli_num_rows($user_check_result) > 0) 
	{
        // The user exists; proceed to update the password.
        $new_password = mysqli_real_escape_string($link, $new_password);
        $hashed_password = sha1($new_password);
		
		$escuser = mysqli_real_escape_string($link, $username);
        $update_query = "UPDATE " . USERS_TABLE . " SET password = '$hashed_password' WHERE id = $user_id AND username = '".$escuser."'";
        $update_result = mysqli_query($link, $update_query);

        if ($update_result) {
            mysqli_close($link); // Close the database connection.
            return true; // Password updated successfully.
        }
    }

    mysqli_close($link); // Close the database connection.
    return false; // User not found or password update failed.
}


?>