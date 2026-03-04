<?php
/*
Plugin Name: nameyour_contact_form
Plugin URI: Developer Site URL
Description: Name that appears in plugin list
Version: 2.0
Author: Your Name
Author URI: Your website URL
*/

/**
 * NOTES:
 * General:
 * - Added a prefix to your functions (and references to them) to ensure they don't conflict with another existing function. Having 2 functions with the same name causes a fatal error. :(
 * In `cf_deliver_mail()`:
 * - `$subject` wasn't defined, so if statement will always returned false; added a `$subject` variable
 * - `$email` in `$headers` was undefined, so if statement always returned false; changed to `$to`
 * - `var_dump()` can be used to output results for debugging
 */
   
//Create a simple contact email form using standard HTML and a few PHP requests
  
   function cf_html_form_code() {
    echo "<div class='cfdiv'>"; //give the element a unique class name to use in your css
    
    echo "<h2 class='cfclass'>We would love to hear from you!</h2>";//className
    
    echo '<form class="cfform" action="' . esc_url( $_SERVER['REQUEST_URI'] ) . '" method="post">'; //className
        echo '<p>';
            echo '<label for="cf-fname">First Name (required)</label> <br />';
            echo 'Name: <input class="cfinput" type="text" name="cf-fname" pattern="[a-zA-Z0-9 ]+" value="' . ( isset( $_POST["cf-name"] ) ? esc_attr( $_POST["cf-fname"] ) : '' ) . '" size="40" />'; //className
        echo '</p>';

        echo '<p>';
            echo '<label for="cf-lname">Last Name (required)</label> <br />';
            echo 'Name: <input class="cfinput" type="text" name="cf-lname" pattern="[a-zA-Z0-9 ]+" value="' . ( isset( $_POST["cf-name"] ) ? esc_attr( $_POST["cf-lname"] ) : '' ) . '" size="40" />'; //className
        echo '</p>';
        
        //Append the code above to collect both:
        //       First Name using "cf-fname" for name and value
        //       Last Name using "cf-lname" for name and value
        
        echo '<p>';
            echo '<label for="cf-phone">Your Phone Number (required)</label> <br />';
            echo '<input class="cfinput" type="text" name="cf-phone" value="' . ( isset( $_POST["cf-phone"] ) ? esc_attr( $_POST["cf-phone"] ) : '' ) . '" size="40" />'; //className
        echo '</p>';
        
        //Duplicate the preceeding code and edit it to create inputs for:
        //       An input to collect "Your Email" use "cf-email" for name and value
        //       An input to collect "Subject" use "cf-subject" for name and value

        
        echo '<p>';
            echo '<label for="cf-message">Your Message (required)</label> <br />';
            echo '<textarea class="cftext" rows="10" cols="35" name="cf-message">' . ( isset( $_POST["cf-message"] ) ? esc_attr( $_POST["cf-message"] ) : '' ) . '</textarea>'; //className
        echo '</p>';
        
        echo '<p><input class="cfinput" type="submit" name="cf-submitted" value="Send"/></p>'; //className
        
    echo '</form>';
    
    echo "</div>";
}

//Check and clean the email of any disturbing stuffola and then send it out
function cf_deliver_mail() {

// if the submit button is clicked, send the email -- note that above the submit button is named "cf_submitted
    if ( isset( $_POST['cf-submitted'] ) ) { 

        $subject = esc_attr( 'Message from WordPress' );

// sanitize form values -- each line checks the input that carries that name from above
         $fname = sanitize_text_field( $_POST["cf-fname"] );
         $lname = sanitize_text_field( $_POST["cf-lname"] );
         $phone = sanitize_text_field( $_POST["cf-phone"] );
         $message = sanitize_textarea_field( $_POST["cf-message"] );
         //Using $fname replacing the function "sanitize_email" in place of "santitize_text_field" create a sanitize statement for email
         //Using $fname as an example create a sanitize statement for subject

         $name = $fname . " " . $lname;

         /* Build email content string */
         $email_content = "First Name: " . $fname . "\r\n";
         $email_content .= "Last Name: " . $lname . "\r\n";
         $email_content .= "Phone: " . $phone . "\r\n";
         $email_content .= "Message: " . $message . "\r\n";
         
         //This creates a variable that will return "Firstname Lastname"
         //notice the insertion of a spacebar surrounded in quotes (in php a "." acts like a "+" sign)
         
        // the get_option() function retrieves the blog administrator's email address
        //as an alternate you could just set this variable $to = 'johndoe@highline.com' (or any email address in quotes)
        $to = get_option( 'admin_email' );

        $headers = "From: $name <$to>" . "\r\n"; //creates header variable for email and adds the name and email address to the variable

    //var_dump echoes user input to screen for debugging. Remove // to activate.
        //echo '<div><pre>';
        //var_dump( $email_content, $to, esc_attr( $headers ) );
        //echo '</pre></div>';

        $mail_error = null;

        // Hook into wp_mail_failed to capture error details before wp_mail() returns false.
        // This works with any mailer, not just PHPMailer.
        add_action(
            'wp_mail_failed',
            function ( $error ) use ( &$mail_error ) {
                $mail_error = $error;
            }
        );

        // If everything is okay and an email has been processed for sending, display a success message for the customer
        if ( wp_mail( $to, $subject, $email_content, $headers ) ) { 
            echo '<div>';
            echo '<p>' . esc_html__( 'Thanks for contacting me, expect a response soon.' ) . '</p>';
            echo '</div>';
        } else { //If everything is not okay send this message to the customer
            echo '<div>';
            echo '<p>' . esc_html__( 'Thanks for contacting me, expect a response soon.' ) . '</p>';

            // Only show diagnostic details when WP_DEBUG is enabled in wp-config.php.
            // This keeps error info away from visitors on live sites.
            if ( defined( 'WP_DEBUG' ) && WP_DEBUG && is_wp_error( $mail_error ) ) {
                echo '<p>' . esc_html( $mail_error->get_error_message() ) . '</p>';
            }

            echo '</div>';
        }
    }
}


//This function calls the deliver_mail and html_form_code 
function cf_shortcode() {
    ob_start(); //This PHP function turns on auto buffering
    cf_deliver_mail(); //Calls the function
    cf_html_form_code(); // calls the function

    return ob_get_clean(); //Discards the buffer contents
}

//This function registers my shortcode with WordPress and calls the function above = cf_shortcode
add_shortcode( 'name_your_form', 'cf_shortcode' );

//You need to be sure to put your plugin name in the above function!!!!!!!!