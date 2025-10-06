<?php

/*
 * This Web Application was developed by LexisPOS With KWED ON JUNE 2019.
 *
 * -----------LEXISPOS CONTATCT----------
 *
 * FULLNAME:   MICHAEL MUKOLU BANWUZIA (MIKI)
 * FACEBOOK:   https://web.facebook.com/infolexispos/
 * TWITTER:    https://twitter.com/miki_20061/
 * EMAIL:      jomaxcomputers@outlook.com
 * PHONE:      +2348063908486 / +2348173948669
 * WEBSITE:    https://www.lexispos.com/
 *
 * -----------KWED'S CONTATCT----------
 *
 * FULLNAME:   WILLIAMS KINGSLEY (KWED)
 * FACEBOOK:   https://web.facebook.com/kwedbh/
 * TWITTER:    https://twitter.com/Kwedbh/
 * INSTAGRAM:  https://www.instagram.com/kwedbh1
 * EMAIL:      kwedng@gmail.com / kingsleywilliamsdaniel@gmail.com / kwedng@outlook.com
 * PHONE:      +2348106164751 / +2349078728644
 * WEBSITE:    https://www.kwed.website/
 *
 * -----------WARNING----------
 *
 * This Web App should not been used in any form without the prior notice written to the above contacts
 *
 * -------- ADJUSTED BY -------------
 *     FULLNAME:   EMMANUEL ADEMIJU
 *     EMAIL:      ademijuemmanuel188@gmail.com
 *     PHONE:      +2348130974397
 * -----------------------------------
 * This script below allows multiple departments to work with one application
 */

class Kwed
{
    public static function url_for($script_path)
    {
        // Ensure path starts with slash
        $script_path = '/' . ltrim($script_path, '/');

        // Get current host (including port if specified, e.g., "localhost:88")
        $host = $_SERVER['HTTP_HOST'];

        // Get the request URI and parse it
        $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

        // Check if this is a LOCAL environment (HTTP)
        $is_local = (
            strpos($host, 'localhost') !== false ||  // Includes ports like localhost:88
            strpos($host, '127.0.0.1') !== false ||
            preg_match('/^192\.168\.\d+\.\d+/', $host) ||  // 192.168.x.x
            preg_match('/^10\.\d+\.\d+\.\d+/', $host)      // 10.x.x.x
        );

        // Use HTTPS if:
        // 1. Already on HTTPS, OR
        // 2. Not a local environment (i.e., production domain)
        $protocol = ($is_local && !(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'))
            ? 'http://'
            : 'https://';

        // Handle localhost with port and subdirectory (like localhost:88/lounge)
        if ($is_local) {
            $path_segments = explode('/', trim($request_uri, '/'));
            $department = !empty($path_segments[0]) ? '/' . $path_segments[0] : '';
            return $protocol . $host . $department . $script_path;
        }
        // Handle online server with subdomain (like lounge.store.com)
        else {
            return $protocol . $host . $script_path;
        }
    }

    // public static function url_for($script_path)
    // {
    //     // Ensure path starts with slash
    //     $script_path = '/' . ltrim($script_path, '/');

    //     // Get current host (including port if specified, e.g., "localhost:88")
    //     $host = $_SERVER['HTTP_HOST'];

    //     // Get first path segment (for department/subdirectory routing)
    //     $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
    //     $segments = explode('/', trim($path, '/'));
    //     $department = !empty($segments[0]) ? '/' . $segments[0] : '';

    //     // Check if this is a LOCAL environment (HTTP)
    //     $is_local = (
    //         strpos($host, 'localhost') !== false ||  // Includes ports like localhost:88
    //         strpos($host, '127.0.0.1') !== false ||
    //         preg_match('/^192\.168\.\d+\.\d+/', $host) ||  // 192.168.x.x
    //         preg_match('/^10\.\d+\.\d+\.\d+/', $host)  // 10.x.x.x
    //     );

    //     // Use HTTPS if:
    //     // 1. Already on HTTPS, OR
    //     // 2. Not a local environment (i.e., .localto.net or production domain)
    //     $protocol = ($is_local && !(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'))
    //         ? 'http://'
    //         : 'https://';

    //     // Build final URL
    //     return $protocol . $host . $department . $script_path;
    // }

    // public static function url_for($script_path)
    // {
    //     // Ensure path starts with slash
    //     $script_path = '/' . ltrim($script_path, '/');

    //     // Get current host (including port if specified, e.g., "localhost:88")
    //     $host = $_SERVER['HTTP_HOST'];

    //     // Get the request URI and parse it
    //     $request_uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    //     // Check if this is a LOCAL environment (HTTP)
    //     $is_local = (
    //         strpos($host, 'localhost') !== false ||  // Includes ports like localhost:88
    //         strpos($host, '127.0.0.1') !== false ||
    //         preg_match('/^192\.168\.\d+\.\d+/', $host) ||  // 192.168.x.x
    //         preg_match('/^10\.\d+\.\d+\.\d+/', $host)      // 10.x.x.x
    //     );

    //     // Use HTTPS if:
    //     // 1. Already on HTTPS, OR
    //     // 2. Not a local environment (i.e., production domain)
    //     $protocol = ($is_local && !(!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'))
    //         ? 'http://'
    //         : 'https://';

    //     // Handle localhost with port and subdirectory (like localhost:88/lounge)
    //     if ($is_local) {
    //         $path_segments = explode('/', trim($request_uri, '/'));
    //         $department = !empty($path_segments[0]) ? '/' . $path_segments[0] : '';
    //         return $protocol . $host . $department . $script_path;
    //     }
    //     // Handle online server with subdomain (like lounge.store.com)
    //     else {
    //         return $protocol . $host . $script_path;
    //     }
    // }

    public static function is_post_request()
    {
        return $_SERVER['REQUEST_METHOD'] == 'POST';
    }

    public static function is_get_request()
    {
        return $_SERVER['REQUEST_METHOD'] == 'GET';
    }

    public static function redirect_to($location)
    {
        header('Location: ' . $location);

        exit;
    }

    public static function h($string)
    {
        return htmlspecialchars($string);
    }

    public static function u($string)
    {
        return urlencode($string);
    }

    public static function r($string)
    {
        return rawurlencode($string);
    }

    public static function e($string)
    {
        global $db;

        return $db->escape_string(trim($string));
    }

    public static function f($string)
    {
        return ucfirst(strtolower(Kwed::h($string)));
    }

    public static function display_errors($errors = array())
    {
        $output = '';

        if (!empty($errors)) {
            $output .= "<div class='alert alert-danger'>";

            $output .= 'Please fix the following errors:';

            $output .= '<ul>';

            foreach ($errors as $error) {
                $output .= '<li>' . Kwed::h($error) . '</li>';
            }

            $output .= '</ul>';

            $output .= '</div>';
        }

        return $output;
    }

    public static function display_session_message()
    {
        global $session;

        $msg = $session->message();

        if (isset($msg) && !empty($msg)) {
            $session->clear_message();

            return '<div class="alert alert-primary" role="alert">'
                . Kwed::h($msg) . '</div>';
        }
    }

    // Call require_login() at the top of any page which needs to

    // require a valid login before granting acccess to the page.

    public static function require_login()
    {
        global $session;

        if (!$session->is_logged_in()) {
            Kwed::redirect_to(Kwed::url_for('/'));
        } else {
            // Do nothing, let the rest of the page proceed
        }
    }

    public static function active_user()
    {
        global $logged_user;

        if ($logged_user->status == '0') {
            print "<script>alert('Your account has been deactivated')</script>";
            Kwed::redirect_to(Kwed::url_for('/logout.php'));
        }
    }

    public static function is_barman()
    {
        global $session;
        global $logged_user;

        if ($logged_user->rank == 'Bar Man') {
        } else {
            Kwed::redirect_to(Kwed::url_for('/'));
        }
    }

    public static function is_cb()
    {
        global $session;
        global $logged_user;

        if ($logged_user->rank == 'Cocktail Bar') {
        } else {
            Kwed::redirect_to(Kwed::url_for('/'));
        }
    }

    public static function is_kitchen()
    {
        global $session;
        global $logged_user;

        if ($logged_user->rank != 'Kitchen') {
            Kwed::redirect_to(Kwed::url_for('/'));
        } else {
            // Do nothing, let the rest of the page proceed
        }
    }

    public static function is_waiter()
    {
        global $session;
        global $logged_user;

        if ($logged_user->rank != 'Waiter') {
            Kwed::redirect_to(Kwed::url_for('/'));
        } else {
            // Do nothing, let the rest of the page proceed
        }
    }

    public static function is_cashier()
    {
        global $session;
        global $logged_user;

        if ($logged_user->rank != 'Cashier') {
            Kwed::redirect_to(Kwed::url_for('/'));
        } else {
            // Do nothing, let the rest of the page proceed
        }
    }

    // is_blank('abcd')

    // * validate data presence

    // * uses trim() so empty spaces don't count

    // * uses === to avoid false positives

    // * better than empty() which considers "0" to be empty

    public static function is_blank($value)
    {
        return !isset($value) || trim($value) === '';
    }

    // has_presence('abcd')

    // * validate data presence

    // * reverse of is_blank()

    // * I prefer validation names with "has_"

    public static function has_presence($value)
    {
        return !is_blank($value);
    }

    // has_length_greater_than('abcd', 3)

    // * validate string length

    // * spaces count towards length

    // * use trim() if spaces should not count

    public static function has_length_greater_than($value, $min)
    {
        $length = strlen($value);

        return $length > $min;
    }

    // has_length_less_than('abcd', 5)

    // * validate string length

    // * spaces count towards length

    // * use trim() if spaces should not count

    public static function has_length_less_than($value, $max)
    {
        $length = strlen($value);

        return $length < $max;
    }

    // has_length_exactly('abcd', 4)

    // * validate string length

    // * spaces count towards length

    // * use trim() if spaces should not count

    public static function has_length_exactly($value, $exact)
    {
        $length = strlen($value);

        return $length == $exact;
    }

    // has_length('abcd', ['min' => 3, 'max' => 5])

    // * validate string length

    // * combines functions_greater_than, _less_than, _exactly

    // * spaces count towards length

    // * use trim() if spaces should not count

    public static function has_length($value, $options)
    {
        if (isset($options['min']) && !Kwed::has_length_greater_than($value, $options['min'])) {
            return false;
        } elseif (isset($options['max']) && !Kwed::has_length_less_than($value, $options['max'])) {
            return false;
        } elseif (isset($options['exact']) && !Kwed::has_length_exactly($value, $options['exact'])) {
            return false;
        } else {
            return true;
        }
    }

    // has_inclusion_of( 5, [1,3,5,7,9] )

    // * validate inclusion in a set

    public static function has_inclusion_of($value, $set)
    {
        return in_array($value, $set);
    }

    // has_exclusion_of( 5, [1,3,5,7,9] )

    // * validate exclusion from a set

    public static function has_exclusion_of($value, $set)
    {
        return !in_array($value, $set);
    }

    // has_string('nobody@nowhere.com', '.com')

    // * validate inclusion of character(s)

    // * strpos returns string start position or false

    // * uses !== to prevent position 0 from being considered false

    // * strpos is faster than preg_match()

    public static function has_string($value, $required_string)
    {
        return strpos($value, $required_string) !== false;
    }

    // has_valid_email_format('nobody@nowhere.com')

    // * validate correct format for email addresses

    // * format: [chars]@[chars].[2+ letters]

    // * preg_match is helpful, uses a regular expression

    //    returns 1 for a match, 0 for no match

    //    http://php.net/manual/en/function.preg-match.php

    public static function has_valid_email_format($value)
    {
        // $email_regex = '/\A[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}\Z/i';

        $email_regex = '/^[\w.%+\-]+@[\w.\-]+\.([A-Za-z]{2}|aero|asia|biz|cat|com|coop|edu|gov|info|int|jobs|mil|mobi|museum|name|net|org|pro|tel|travel|xxx)$/';

        return preg_match($email_regex, $value) === 1;
    }

    public static function has_valid_username($value)
    {
        // $email_regex = '/\A[A-Z0-9._%+-]+@[A-Z0-9.-]+\.[A-Z]{2,}\Z/i';

        $username_regex = '/^[a-z\d_]{5,20}$/i';

        return preg_match($username_regex, $value) === 1;
    }

    // has_unique_page_menu_name('History')

    // * Validates uniqueness of pages.menu_name

    // * For new records, provide only the menu_name.

    // * For existing records, provide current ID as second arugment

    //   has_unique_page_menu_name('History', 4)

    public static function has_unique_topic_name($name, $current_id = '0')
    {
        global $db;

        $sql = 'SELECT * FROM news ';

        $sql .= "WHERE name='" . $db->escape_string($name) . "' ";

        $sql .= "AND id != '" . $db->escape_string($current_id) . "'";

        // echo $sql;

        $category_set = Kwed::mq($db, $sql);

        $category_count = mysqli_num_rows($category_set);

        mysqli_free_result($category_set);

        return $category_count === 0;
    }

    public static function has_unique_admin_username($username, $current_admin_id = '0')
    {
        $admin = Admin::find_by_username($username);

        if ($admin === false || $admin->id == $current_admin_id) {
            return true;
        } else {
            return false;
        }
    }

    public static function is_ajax_request()
    {
        return isset($_SERVER['HTTP_X_REQUESTED_WITH']) &&
            $_SERVER['HTTP_X_REQUESTED_WITH'] == 'XMLHttpRequest';
    }

    public static function random_number($length = 13)
    {
        $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $charactersLength = strlen($characters);
        $randomString = '';
        for ($i = 0; $i < $length; $i++) {
            $randomString .= $characters[rand(0, $charactersLength - 1)];
        }
        return strtolower($randomString);
    }

    public static function forum_slug($id, $string)
    {
        $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string . '-' . Kwed::random_number(10))));
        return '/forum/' . $id . '-' . $slug . '.html';
    }

    public static function music_slug($id, $string)
    {
        $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string . '-' . Kwed::random_number(10))));
        return '/music/' . $id . '-' . $slug . '.html';
    }

    public static function video_slug($id, $string)
    {
        $slug = preg_replace('/[^a-z0-9-]+/', '-', trim(strtolower($string . '-' . Kwed::random_number(10))));
        return '/videos/' . $id . '-' . $slug . '.html';
    }

    public static function get_string_between($string, $start, $end)
    {
        $string = ' ' . $string;
        $ini = strpos($string, $start);
        if ($ini == 0) {
            return '';
        }

        $ini += strlen($start);
        $len = strpos($string, $end, $ini) - $ini;
        return substr($string, $ini, $len);
    }

    public static function time_ago($timestamp)
    {
        $time_ago = strtotime($timestamp);
        $current_time = time();
        $time_difference = $current_time - $time_ago;
        $seconds = $time_difference;
        $minutes = round($seconds / 60);  // value 60 is seconds
        $hours = round($seconds / 3600);  // value 3600 is 60 minutes * 60 sec
        $days = round($seconds / 86400);  // 86400 = 24 * 60 * 60;
        $weeks = round($seconds / 604800);  // 7*24*60*60;
        $months = round($seconds / 2629440);  // ((365+365+365+365+366)/5/12)*24*60*60
        $years = round($seconds / 31553280);  // (365+365+365+365+366)/5 * 24 * 60 * 60
        if ($seconds <= 60) {
            return 'Just Now';
        } else if ($minutes <= 60) {
            if ($minutes == 1) {
                return 'one minute ago';
            } else {
                return "$minutes minutes ago";
            }
        } else if ($hours <= 24) {
            if ($hours == 1) {
                return 'an hour ago';
            } else {
                return "$hours hrs ago";
            }
        } else if ($days <= 7) {
            if ($days == 1) {
                return 'yesterday';
            } else {
                return "$days days ago";
            }
        } else if ($months <= 12) {
            if ($months == 1) {
                return 'a month ago';
            } else {
                return "$months months ago";
            }
        }
    }
}
