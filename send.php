<?php

// use Infobip\Configuration;
// use Infobip\Api\SmsApi;
// use Infobip\Model\SmsDestination;
// use Infobip\Model\SmsTextualMessage;
// use Infobip\Model\SmsAdvancedTextualRequest;
// use Twilio\Rest\Client;

// require __DIR__ . "/vendor/autoload.php";

// $number = $_POST["number"];
// $message = $_POST["message"];

// if ($_POST["provider"] === "infobip") {


//     $base_url = "";
//     $api_key = "";

//     $configuration = new Configuration(host: $base_url, apiKey: $api_key);

//     $api = new SmsApi(config: $configuration);

//     $destination = new SmsDestination(to: $number);

//     $message = new SmsTextualMessage(
//         destinations: [$destination],
//         text: $message,
//         from: "CatbaV System"
//     );

//     $request = new SmsAdvancedTextualRequest(messages: [$message]);

//     $response = $api->sendSmsMessage($request);

// } else {   // Twilio

//     $account_id = "";
//     $auth_token = "";

//     $client = new Client($account_id, $auth_token);

//     $twilio_number = "+ your outgoing Twilio phone number";

//     $client->messages->create(
//         $number,
//         [
//             "from" => $twilio_number,
//             "body" => $message
//         ]
//     );
// }

// echo "Message sent.";

$number = $_POST["number"];
$message = $_POST["message"];

if ($_POST["provider"] === "infobip") {

	$message = [
		"secret" => "1f908b6e091ebd8ca2301151f1e6d1f8b1930742", // your API secret from (Tools -> API Keys) page
		"mode" => "devices",
		"device" => "00000000-0000-0000-92d0-63e7ae70981c",
		"sim" => 1,
		"priority" => 1,
		"phone" => "$number",
		"message" => "$message"
	];

	$cURL = curl_init("https://sms.teamssprogram.com/api/send/sms");
	curl_setopt($cURL, CURLOPT_RETURNTRANSFER, true);
	curl_setopt($cURL, CURLOPT_POSTFIELDS, $message);
	$response = curl_exec($cURL);
	curl_close($cURL);

	$result = json_decode($response, true);

	// do something with response
	print_r($result);
	
}

// test
