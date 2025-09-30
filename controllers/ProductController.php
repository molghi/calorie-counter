<?php

    class ProductController {

        public function fetch_products ($search) {
            $search = str_replace(' ', '_', strtolower(trim($search)));
            $url = "https://trackapi.nutritionix.com/v2/natural/nutrients";

            $data = json_encode(['query' => $search]);

            $ch = curl_init($url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
            curl_setopt($ch, CURLOPT_HTTPHEADER, [
                "x-app-id: fabe0e7b",
                "x-app-key: 42c0c150e53ef6514b8232e72c751f5e",
                "Content-Type: application/json",
                "Accept: application/json"
            ]);

            $result = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            if ($httpCode !== 200) {
                header('Content-Type: application/json');
                echo json_encode(['error' => 'API request failed', 'http_code' => $httpCode, 'response' => $result]);
                exit;
            }

            header('Content-Type: application/json');
            echo $result;   // if i do ajax req, i must echo it out, not return
            
            
            // $url = "https://platform.fatsecret.com/rest/foods/search/v1?search_expression=" . urlencode($search) . "&max_results=10&format=json";
            // $clientId = 'dff846bdd64a46c2b7b777d406f608fa';
            // $clientSecret = 'c6e5a6753bfc4d38837b3e9c8cfe21a0';

            // $ch = curl_init('https://oauth.fatsecret.com/connect/token');
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, [
            //     'Authorization: Basic ' . base64_encode("$clientId:$clientSecret"),
            //     'Content-Type: application/x-www-form-urlencoded'
            // ]);
            // curl_setopt($ch, CURLOPT_POSTFIELDS, 'grant_type=client_credentials');

            // $response = curl_exec($ch);
            // curl_close($ch);

            // $data = json_decode($response, true);
            // $accessToken = $data['access_token'];

            // $ch = curl_init('https://platform.fatsecret.com/rest/foods/search/v1?search_expression=' . $search . '&max_results=10&format=json');
            // curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            // curl_setopt($ch, CURLOPT_HTTPHEADER, [
            //     "Authorization: Bearer $accessToken"
            // ]);
            // $response = curl_exec($ch);
            // curl_close($ch);

            // echo $response; // send to browser as JSON
        }

    }