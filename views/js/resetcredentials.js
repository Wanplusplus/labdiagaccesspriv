$(document).ready(function() {
    let currentUsername = null;
    
    // Validate button click
    $('#btn-validate').on('click', function() {
        const username = $('#currentuser').val().trim();
        const password = $('#currentpass').val().trim();
        
        // Validation: Check if empty
        if (!username || !password) {
            Swal.fire({
                icon: 'warning',
                title: 'Empty Fields',
                text: 'Username and password cannot be empty!'
            });
            return;
        }
        
        // AJAX call to validate
        $.ajax({
            url: 'ajax/resetcredentials_validate.ajax.php',
            type: 'POST',
            data: {
                action: 'validate',
                username: username,
                password: password
            },
            success: function(response) {
                const data = JSON.parse(response);
                if (data.success) {
                    currentUsername = username;
                    $('#newuser, #newpass').prop('disabled', false);
                    $('#btn-reset').prop('disabled', false);
                    $('#newpass').focus();
                    $('#newuser').focus();
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Credentials',
                        text: data.message
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to connect to server.'
                });
            }
        });
    });
    
    // Reset button click
    $('#btn-reset').on('click', function() {
        const newUsername = $('#newuser').val().trim();
        const newPassword = $('#newpass').val().trim();
        
        // Validation: Check if empty
        if (!newUsername || !newPassword) {
            Swal.fire({
                icon: 'warning',
                title: 'Empty Fields',
                text: 'New username and password cannot be empty!'
            });
            return;
        }
        
        // AJAX call to reset
        $.ajax({
            url: 'ajax/resetcredentials_validate.ajax.php',
            type: 'POST',
            data: {
                action: 'reset',
                oldUsername: currentUsername,
                newUsername: newUsername,
                newPassword: newPassword
            },
            success: function(response) {
                if (response === 'ok') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Reset Successful',
                        text: 'Credentials have been updated successfully!'
                    }).then(() => {
                        window.location = 'resetcredentials';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Reset Failed',
                        text: 'Failed to update credentials. ' + response
                    });
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Error',
                    text: 'Failed to connect to server.'
                });
            }
        });
    });
});