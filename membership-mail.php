<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve form data
    $member_name = $_POST['member_name'];
    $member_tel_no = $_POST['member_tel_no'];
    $member_place_and_district = $_POST['member_place_and_district'];
    $member_places_in_india_and_abroad = $_POST['member_places_in_india_and_abroad'];
    $full_name_and_address_of_member = $_POST['full_name_and_address_of_member'];
    $member_grand_father_full_name = $_POST['member_grand_father_full_name'];
    $member_grand_father_age = $_POST['member_grand_father_age'];
    $member_father_full_name = $_POST['member_father_full_name'];
    $member_father_age = $_POST['member_father_age'];
    $member_mother_full_name = $_POST['member_mother_full_name'];
    $member_mother_age = $_POST['member_mother_age'];
    $member_wife_full_name = $_POST['member_wife_full_name'];
    $member_wife_adhaar = $_POST['member_wife_adhaar'];
    $member_wife_age = $_POST['member_wife_age'];
    $member_wife_father_name = $_POST['member_wife_father_name'];
    $member_wife_father_adhaar = $_POST['member_wife_father_adhaar'];
    $member_children_name = $_POST['member_children_name'];
    $member_children_adhaar = $_POST['member_children_adhaar'];
    $member_children_age = $_POST['member_children_age'];
    
    

    // Email content
    $to = "lijojohn@wmimc.com"; 
    $email_body = "You have received a new Membership Application from $member_name ($member_tel_no):
        \n\nDETAILS
        \nMember Name:$member_name,
        \nMember Tel No:$member_tel_no,
        \nMember Place And District:$member_place_and_district,
        \nMember Places in India or Abroad:$member_places_in_india_and_abroad,
        \nFull Name & Address Of Member:$full_name_and_address_of_member,
        \nMember Grand Father Full Name:$member_grand_father_full_name,Age:$member_grand_father_age,
        \nMember Father Full Name:$member_father_full_name,Age:$member_father_age,
        \nMember Mother Full Name:$member_mother_full_name,Age:$member_mother_age,
        \nMember Wife Full Name:$member_wife_full_name,Adhaar:$member_wife_adhaar,Age:$member_wife_age,
        \nMember Wife Father Name:$member_wife_father_name,Adhaar:$member_wife_father_adhaar,Age:,
        \nMember Children Name:$member_children_name,Adhaar:$member_children_adhaar,Age:$member_children_age";
        
    $subject = "New message from $member_name";
    // Send email
    $headers = "From: $member_name\r\nReply-To: $member_name";
    $mail_sent = mail($to, $subject, $email_body, $headers);

    if ($mail_sent) {
        header("Location: get-membership.php?status=success");
        exit();
    } else {
        header("Location: get-membership.php?status=error");
        exit();
    }
    
} else {
    echo "Method not allowed.";
}
?>