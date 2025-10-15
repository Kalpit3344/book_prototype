// [CO4, CO6] JQuery and AJAX for interactive Upvote/Downvote
$(document).ready(function () {
    // Attach click handler to any element with the class 'upvote-btn'
    $('.upvote-btn').click(function (e) {
        e.preventDefault(); // Stop the default link action

        let $button = $(this);
        let reviewId = $button.data('review-id');
        let $voteCountElement = $('#votes-' + reviewId); // Select the vote count display cell

        // Disable button during request to prevent multiple clicks
        $button.prop('disabled', true).text('Voting...');

        $.ajax({
            url: 'vote_handler.php',
            type: 'POST',
            dataType: 'json', // Expect JSON response
            data: {
                review_id: reviewId
            },
            success: function (response) {
                if (response.success) {
                    // Update the count on the page without reload
                    $voteCountElement.text(response.new_count);
                    $button.text('Voted!').addClass('voted');

                    // Show success message
                    showMessage(response.message, 'success');
                } else {
                    // Re-enable button on failure
                    $button.prop('disabled', false).text('👍');
                    showMessage(response.message || 'Voting failed', 'error');
                }
            },
            error: function (xhr, status, error) {
                // Re-enable button on error
                $button.prop('disabled', false).text('👍');
                showMessage('An error occurred during voting. Please try again.', 'error');
                console.error('AJAX Error:', error);
            }
        });
    });

    // Function to show messages
    function showMessage(message, type) {
        // Remove existing messages
        $('.message').remove();

        // Create new message
        let messageClass = type === 'success' ? 'success-message' : 'error-message';
        let $message = $('<div class="message ' + messageClass + '">' + message + '</div>');

        // Insert at top of main content
        $('main').prepend($message);

        // Auto-hide after 5 seconds
        setTimeout(function () {
            $message.fadeOut(function () {
                $(this).remove();
            });
        }, 5000);
    }
});