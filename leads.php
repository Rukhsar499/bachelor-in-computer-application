  <?php
  session_start();

  ini_set("display_errors", 1);
  ini_set("display_startup_errors", 1);
  error_reporting(E_ALL);

  $CRMapiUrl = "https://providerapi.tcportal.online/api/v1/collect_data_dw";

  $resultJson = "success";
  if ($resultJson == "success") {
      // echo "<pre>";
      // var_dump($_POST);
      // die();

      $name = $_POST["name"];

      $contact_no = $_POST["phone"];
      $email = isset($_POST["email"]) ? $_POST["email"] : "";

      $enquiry = " ";
      $enquiry = isset($_POST["message"]) ? $_POST["message"] : "";
      $courses_select = isset($_POST["course"]) ? $_POST["course"] : "";
      $location = " ";
      $location = isset($_POST["location"]) ? $_POST["location"] : "";
      $subject = " ";
      $subjects = isset($_POST["subject"]) ? $_POST["subject"] : "";
      $altMobile = " ";
      $altMobile = isset($_POST["altMobile"]) ? $_POST["altMobile"] : "";

      $utm_source =
          isset($_POST["utm_source"]) && $_POST["utm_source"] != ""
              ? trim($_POST["utm_source"])
              : "";
      $utm_medium =
          isset($_POST["utm_medium"]) && $_POST["utm_medium"] != ""
              ? trim($_POST["utm_medium"])
              : "";
      $utm_campaign =
          isset($_POST["utm_campaign"]) && $_POST["utm_campaign"] != ""
              ? trim($_POST["utm_campaign"])
              : "";

      $redirect_from = isset($_POST["redirect_from"])
          ? $_POST["redirect_from"]
          : "";

      $state = " ";
      if (isset($_POST["state"])) {
          $state = $_POST["state"];
      }

      $career = 0;
      if (!empty($_FILES["resume"]["name"])) {
          $fn1 = $_FILES["resume"]["name"];
          $ext1 = explode(".", $fn1);
          $ext = end($ext1);
          $fn = time() . rand(1000, 9999) . "." . $ext;
          $career = 1;
          if (
              strtolower($ext) == "jpeg" ||
              strtolower($ext) == "jpg" ||
              strtolower($ext) == "png" ||
              strtolower($ext) == "docx" ||
              strtolower($ext) == "pdf"
          ) {
              $career = 1;
              $subjects = "Career Lead";
              if (
                  move_uploaded_file(
                      $_FILES["resume"]["tmp_name"],
                      "files/" . $fn
                  )
              ) {
                  $qy["resume"] = $fn;
              }
          }
      }

      $qy["entrydate"] = date("Y-m-d H:i:s");
      $qy["name"] = $name;
      $qy["email"] = $email;
      $qy["phone"] = $contact_no;
      $qy["query"] = $enquiry;
      $qy["subjects"] = $subjects;
      $qy["apply_for"] = $courses_select;
      $qy["location"] = $location;
      $qy["altMobile"] = $altMobile;
      $qy["state"] = $state;
      $qy["educational_qualification"] = isset(
          $_POST["qualification"]
      )
          ? $_POST["qualification"]
          : "";
      $qy["course_Interested_in"] = isset($_POST["course_Interested_in"])
          ? $_POST["course_Interested_in"]
          : "";

      $qy["utm_source"] = $utm_source;
      $qy["utm_medium"] = $utm_medium;
      $qy["utm_campaign"] = $utm_campaign;

      //echo"<pre>";
      //print_r($qy);
      //die;

      
      $date = date("Y-m-d H:i:s");

      // echo "<pre>";
      // var_dump($name);
      // var_dump($email);
      // var_dump($_POST);
      // die();

      if ($name != "") {
          $mail = "success";
          if ($mail=="error") {
              echo "Message has been not sent<p>";

              echo "Mailer Success: " . $mail->ErrorInfo;

              exit();
          } else {
              
              $servername = "localhost";
              $username = "moople_NewFormSudhirusers";
              $password = "uk_J,yVTv}HTr{C0";
              $dbname = "moople_NewFormSudhir";

              // Create connection
              $conn = new mysqli($servername, $username, $password, $dbname);
              // Check connection
              if ($conn->connect_error) {
                  die("Connection failed: " . $conn->connect_error);
              }

              $sql =
                  "INSERT INTO leads (entrydate, name, email, phone, lead_status, remarks, altphone, action_status, action_status_date, lead_status_others, course_applied, department, resume, location, query, subjects, apply_for, state, phone_verifyed, lead_source, utm_source, utm_medium, utm_campaign, utm_content, utm_term, last_modified_id, last_modified_on, created_id, assign_id, qualification, address, redirect_from)
            VALUES ('" .
                  $qy["entrydate"] .
                  "', '" .
                  $qy["name"] .
                  "', '" .
                  $qy["email"] .
                  "','" .
                  $qy["phone"] .
                  "','','','" .
                  $qy["altMobile"] .
                  "','FORWARD','" .
                  $qy["entrydate"] .
                  "','','" .
                  $qy["course_Interested_in"] .
                  "','','','" .
                  $qy["location"] .
                  "','" .
                  $qy["query"] .
                  "','" .
                  $qy["subjects"] .
                  "','" .
                  $qy["apply_for"] .
                  "','" .
                  $qy["state"] .
                  "','0','','" .
                  $qy["utm_source"] .
                  "','" .
                  $qy["utm_medium"] .
                  "','" .
                  $qy["utm_campaign"] .
                  "','','','0','" .
                  $qy["entrydate"] .
                  "','0','0','" .
                  $qy["educational_qualification"] .
                  "','','" .
                  $redirect_from .
                  "')";

              // echo "<pre>";
              // var_dump($sql);
              // die();

              //$conn->query($sql);
              try {
    if ($conn->query($sql) === true) {
        $lastLeadId = $conn->insert_id;
    } else {
        throw new Exception($conn->error, $conn->errno);
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062 || strpos($e->getMessage(), 'Duplicate lead') !== false) {
        $conn->close();

        echo "<script language='javascript' type='text/javascript'>
            window.location = 'https://moople.behalacollege.in/bachelor-in-computer-application/thankyou.html';
        </script>";
        exit();
    } else {
        throw $e;
    }
}

              //}

              ########## CRM API
              $apiPayload = [
                  "entry_date" => date("d-m-Y", strtotime($qy["entrydate"])),
                  "candidate_name" => $qy["name"],
                  "candidate_number" => $qy["phone"],
                  "alternative_number" => $qy["altMobile"],
                  "email_id" => $qy["email"],
                  "qualification" => $qy["educational_qualification"],
                  "location" => $qy["location"],
                  "postal_code" => "",
                  "query" => $qy["query"],
                  "source" => "Adwords",
                  "enquiry_type" => "",
                  "institution" => "",
                  "course" => $qy["apply_for"],
                  "entry_by" => "7903110067",//"7304792484",
                  "udf1" => $qy["utm_campaign"],
                  "udf2" => $qy["utm_source"],
                  "udf3" => $qy["utm_medium"],
                  "udf4" => $redirect_from,
                  "udf5" => "",
              ];

              $ch = curl_init($CRMapiUrl);
              curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
              curl_setopt($ch, CURLOPT_POST, true);
              $jsonPayload = json_encode($apiPayload);
              if ($jsonPayload === false) {
                  $jsonPayload = "{}";
              }
              curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
              curl_setopt($ch, CURLOPT_HTTPHEADER, [
                  "Content-Type: application/json",
              ]);
              curl_setopt($ch, CURLOPT_USERPWD, "moople_users:2@09ttlF@321#$");

              $apiResponse = curl_exec($ch);
              $curlError = curl_error($ch);
              curl_close($ch);

              $crm_status = "ERROR";
              $crm_error_message = "Unknown Error";

              /* ===== RESPONSE PARSE ===== */
              if ($apiResponse) {
                  $respArr = json_decode($apiResponse, true);

                  if (isset($respArr["status"])) {
                      $status = $respArr["status"];
                      $inserted = $respArr["data"][0]["Inserted"] ?? false;

                      if ($status == 0) {
                          $crm_status = "SUCCESS";
                          $crm_error_message = "Inserted into CRM";
                      } else {
                          $crm_status = "ERROR";
                          $crm_error_message = "NOT Inserted in CRM";
                      }

                      //   if ($status == 0 && $inserted == false) {
                      //       $crm_status = "ERROR";
                      //       $crm_error_message = "CRM System Inserted = success and Main Table Inserted = error";
                      //   }

                      //   if ($status == 0 && $inserted == true) {
                      //       $crm_status = "SUCCESS";
                      //       $crm_error_message = "CRM System Inserted = success and Main Table Inserted = success";
                      //   }
                  }
              } else {
                  if ($apiResponse === false) {
                      $crm_status = "ERROR";
                      $crm_error_message = "CRM API CURL Failed";
                      //$apiResponse = curl_error($ch);
                  }
              }

              $storeData = [
                  "payload" => $apiPayload,
                  "response_raw" => $apiResponse,
                  "curl_error" => $curlError,
                  "timestamp" => date("Y-m-d H:i:s"),
              ];
              $updateSql =
                  "UPDATE leads SET
              crm_status = '" .
                  $crm_status .
                  "',
              crm_error_message = '" .
                  $conn->real_escape_string($crm_error_message) .
                  "',
              crm_api_response = '" .
                  $conn->real_escape_string(json_encode($storeData)) .
                  "'
              WHERE id = " .
                  $lastLeadId .
                  "
              LIMIT 1
              ";

              $conn->query($updateSql);

              $conn->close();
              ########## CRM API
              echo "<script language='javascript' type='text/javascript'> 
          
              window.location = 'https://moople.behalacollege.in/bachelor-in-computer-application/thankyou.html';</script>";
              

              $c = 1;
          }
      }
      if (!isset($c)) {
          header("location:https://moople.behalacollege.in/bachelor-in-computer-application/");
      }
  } else {
      echo "<script language='javascript' type='text/javascript'> 
          alert('Captcha invalid');
          window.location = 'https://moople.behalacollege.in/bachelor-in-computer-application/';</script>";
  }


?>
