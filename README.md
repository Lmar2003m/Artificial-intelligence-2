# Artificial-intelligence-2
# Robot Arm Control Panel

This project provides a web-based control panel for a robot arm, allowing users to save and run different poses. The system uses PHP for backend logic and MySQL for database management.

## Table of Contents

  - [Project Files](https://www.google.com/search?q=%23project-files)
  - [Features](https://www.google.com/search?q=%23features)
  - [Database Structure](https://www.google.com/search?q=%23database-structure)
  - [How to Use](https://www.google.com/search?q=%23how-to-use)

## Project Files

  - `index.php`: The main control panel interface. This file contains the HTML for the user interface, including sliders for each of the six motors and buttons to save, run, and reset poses. It also displays a table of saved poses fetched from the database and includes JavaScript for handling "Load" and "Remove" button clicks.
  - `save_pose.php`: This script handles saving new poses to the database. It receives motor values and an action (save or run) from the form in `index.php`. Based on the action, it sets a `status` flag (1 for run, 0 for save) before inserting the data into the `poses` table using a prepared statement for security.
  - `load_pose.php`: This script retrieves a specific pose from the database by its ID. It returns the pose data as a JSON object, which is then used by the JavaScript in `index.php` to update the motor sliders.
  - `delete_pose.php`: This script removes a pose from the database based on the provided ID. It sends a confirmation message back to the user.
  - `get_run_pose.php`: This script queries the database for any pose with a `status` of `1` (indicating it should be run). If found, it returns the pose data as a JSON object; otherwise, it returns a status of `0`.
  - `update_status.php`: This script is used to reset the `status` of a pose to `0` after it has been executed.
  - `db.sql`: This file contains the SQL commands to create the `robot_arm` database and the `poses` table. The `poses` table stores the angle values for each of the six motors, a `status` flag, and a timestamp.
  - `user_form.html`: A separate, simple HTML file for adding a new user with a name and age. This file is not directly related to the robot arm control panel but was included in the provided files.

## Features

  - **Six-Axis Control**: Control six motors with individual range sliders (0 to 180 degrees).
  - **Save Poses**: Save the current motor configuration to the database.
  - **Run Poses**: Save a pose with a special flag to indicate it should be executed by the robot.
  - **View Saved Poses**: A table displays all saved poses with their motor values.
  - **Load Poses**: Load a saved pose from the table to the control sliders.
  - **Remove Poses**: Delete a saved pose from the database.
  - **Database Management**: SQL script to set up the necessary database and table.

## Database Structure

The project uses a MySQL database named `robot_arm` with a single table, `poses`.

The `poses` table has the following columns:

  - `id`: `INT`, `AUTO_INCREMENT`, `PRIMARY KEY`
  - `motor1` to `motor6`: `INT`, `NOT NULL` (stores motor angles).
  - `status`: `INT`, `DEFAULT 0` (1 for "run," 0 for "saved only").
  - `created_at`: `TIMESTAMP`, `DEFAULT CURRENT_TIMESTAMP`.

## How to Use

1.  **Database Setup**: Run the commands in `db.sql` to create the database and table.
2.  **Server Configuration**: Place all PHP files and the HTML file in your web server directory (e.g., `htdocs` for XAMPP).
3.  **Database Connection**: Ensure the database connection details in the PHP files (`localhost`, `root`, \`\`, `robot_arm`) match your MySQL setup.
4.  **Access the Control Panel**: Open `index.php` in your web browser to access the interface.
5.  **Control the Arm**: Use the sliders to set motor positions and the buttons to interact with the system.
