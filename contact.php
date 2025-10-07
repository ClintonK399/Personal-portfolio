<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Contact Me</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 flex items-center justify-center min-h-screen p-4">
  <div class="bg-white p-8 rounded-2xl shadow-2xl w-full max-w-md border border-gray-100">
    <h2 class="text-3xl font-bold mb-6 text-center text-gray-800 bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
      Contact Me
    </h2>

    <?php
    // PHP processing logic
    $success_message = '';
    $error_message = '';

    // Check if form was submitted
    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        // Database credentials
        $host = 'localhost';
        $db   = 'contact_form_db';
        $user = 'root';
        $pass = '';

        // Connect to MySQL
        $conn = new mysqli($host, $user, $pass, $db);

        // Check connection
        if ($conn->connect_error) {
            $error_message = "Connection failed: " . $conn->connect_error;
        } else {
            // Get and sanitize form data
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);
            $message = trim($_POST['message']);

            // Validate email
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $error_message = "Invalid email format.";
            } else {
                // Insert into database
                $stmt = $conn->prepare("INSERT INTO contact_messages (name, email, message) VALUES (?, ?, ?)");
                $stmt->bind_param("sss", $name, $email, $message);

                if ($stmt->execute()) {
                    $success_message = "Message sent successfully!";
                } else {
                    $error_message = "Error: " . $stmt->error;
                }

                $stmt->close();
            }
            $conn->close();
        }
    }
    ?>

    <!-- Display Success/Error Messages -->
    <?php if ($success_message): ?>
        <div class="mb-6 p-4 bg-green-100 border border-green-400 text-green-700 rounded-lg transition-all duration-300">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($error_message): ?>
        <div class="mb-6 p-4 bg-red-100 border border-red-400 text-red-700 rounded-lg transition-all duration-300">
            <div class="flex items-center">
                <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                </svg>
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        </div>
    <?php endif; ?>

    <form method="POST" action="" class="space-y-6">
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Name</label>
        <input type="text" name="name" required
               value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
               class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                      focus:ring-2 focus:ring-blue-500 focus:border-transparent
                      hover:border-blue-400 transition-all duration-200
                      active:border-blue-500 active:ring-2 active:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
        <input type="email" name="email" required
               value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
               class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                      focus:ring-2 focus:ring-blue-500 focus:border-transparent
                      hover:border-blue-400 transition-all duration-200
                      active:border-blue-500 active:ring-2 active:ring-blue-200">
      </div>
      <div>
        <label class="block text-sm font-semibold text-gray-700 mb-2">Message</label>
        <textarea name="message" required rows="4"
                  class="mt-1 block w-full px-4 py-3 border border-gray-300 rounded-lg shadow-sm 
                         focus:ring-2 focus:ring-blue-500 focus:border-transparent
                         hover:border-blue-400 transition-all duration-200
                         active:border-blue-500 active:ring-2 active:ring-blue-200
                         resize-none"><?php echo isset($_POST['message']) ? htmlspecialchars($_POST['message']) : ''; ?></textarea>
      </div>
      <button type="submit"
              class="w-full bg-gradient-to-r from-blue-600 to-indigo-600 text-white py-3 px-4 rounded-lg 
                     shadow-lg hover:from-blue-700 hover:to-indigo-700 
                     active:from-blue-800 active:to-indigo-800 
                     transform hover:scale-[1.02] active:scale-[0.98]
                     transition-all duration-200 ease-in-out
                     font-semibold tracking-wide
                     hover:shadow-xl active:shadow-inner">
        Send Message
      </button>
    </form>
  </div>
</body>
</html>


