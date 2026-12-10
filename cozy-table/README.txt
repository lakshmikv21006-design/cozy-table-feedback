THE COZY TABLE
Restaurant feedback form | College practical

Run with XAMPP on Windows
1. Start Apache in the XAMPP Control Panel. Apache runs PHP.
2. Extract the ZIP. Copy the cozy-table folder into C:\xampp\htdocs\.
   Check that C:\xampp\htdocs\cozy-table\index.html exists.
3. Open http://localhost/cozy-table/ in your browser.
   If Apache uses port 8080, use http://localhost:8080/cozy-table/.
   Use the localhost address when demonstrating the PHP submission.

Two-minute demonstration
1. Press Submit feedback with an empty form. A required field is highlighted.
2. Enter a name, email and past visit date. Try moving the pointer across
   the stars, then click a score in each category. With a keyboard, use Tab
   to reach a rating and the arrow keys to choose the score.
3. Choose a favourite and Yes or No. Type a comment and watch its counter.
   Try Reset form to clear the text, ratings, selections and count.
4. Fill the form again. Give the categories different scores such as
   5, 4, 3 and 2 so they are easy to identify in the summary.
5. Submit. The browser loads process.php and displays your name, visit details,
   all four scores and both text responses. Empty optional responses show a dash.

How it works
index.html       Defines the eleven fields and posts them to process.php.
style.css        Provides responsive layouts, gingham, the pudding illustration
                 and the feedback summary card.
script.js        Uses jQuery for star previews, name validation, the character
                 counter and reset. Required fields also use browser validation.
vendor/          Includes jQuery and its licence for offline use.
process.php      Reads POST values, validates them and renders escaped text
                 into an HTML summary. Invalid data returns HTTP status 422.

Feedback is displayed for the current submission. No database setup is needed.
Visit dates use the restaurant's local time in India.
