<?php
use net\authorize\api\contract\v1 as AnetAPI;
use net\authorize\api\controller as AnetController;

class ADN { 

    public static function  adn_create_customer_profile( $email , $description ) { 
        
        define("AUTHORIZENET_LOG_FILE", "phplog");

        // Atlas class autoloader
        require( \env::$paths['methods'] . '/../autoloader_atlas.php' );

        // Load application configuration
        $config = new \Atlas\Config( file_get_contents( \env::$paths['methods']. '/../config.ini' ));
    
        // Vendor path
        require( $config->get( 'paths\vendor' ));

        /* Create a merchantAuthenticationType object with authentication details
        retrieved from the constants file */
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName("84vYBBw6K");
        $merchantAuthentication->setTransactionKey("99Bg86e5D967hAAu");
        
        // Set the transaction's refId
        $refId = 'ref' . time();

        // Create a new CustomerProfileType and add the payment profile object
        $customerProfile = new AnetAPI\CustomerProfileType();
        $customerProfile->setDescription( $description );
        $customerProfile->setMerchantCustomerId("M_" . time());
        $customerProfile->setEmail( $email );

        // Assemble the complete transaction request
        $request = new AnetAPI\CreateCustomerProfileRequest();
        $request->setMerchantAuthentication( $merchantAuthentication );
        $request->setRefId( $refId );
        $request->setProfile( $customerProfile );

        // Create the controller and get the response
        $controller = new AnetController\CreateCustomerProfileController( $request );
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);
    
        if (($response != null) && ($response->getMessages()->getResultCode() == "Ok")) {
            
            $Profile_id = $response->getCustomerProfileId();
            $response = $Profile_id;

        } else {
  
            $errorMessages = $response->getMessages()->getMessage();
            $response = "Invalid response :\n" . $errorMessages[0]->getCode() . " " . $errorMessages[0]->getText() . "\n"; 
            error_log( $response );
        }

        return $response;
    
    }

    public static function adn_create_customer_payment_profile( $customer_profileid, $params )
    {
        define("AUTHORIZENET_LOG_FILE", "phplog");

        $customer_id     = $params['customer_id'];
        $custmer_type    = $params['custmer_type'];
        $first_name      = $params['first_name'];
        $last_name       = $params['last_name'];
        $company         = $params['company'];
        $address         = $params['address'];
        $city            = $params['city'];
        $state           = $params['state'];
        $zip             = $params['zip'];
        $country         = $params['country'];
        $card_number     = $params['card_number'];
        $expiration_date = $params['expiration_date'];


        // Atlas class autoloader
        require( \env::$paths['methods'] . '/../autoloader_atlas.php' );

        // Load application configuration
        $config = new \Atlas\Config( file_get_contents( \env::$paths['methods']. '/../config.ini' ));
    
        // Vendor path
        require( $config->get( 'paths\vendor' ));

        /* Create a merchantAuthenticationType object with authentication details
        retrieved from the constants file */
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName("84vYBBw6K");
        $merchantAuthentication->setTransactionKey("99Bg86e5D967hAAu");
    
        // Set the transaction's refId
        $refId = 'ref' . time();

        // Set credit card information for payment profile
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber( $card_number );
        $creditCard->setExpirationDate( $expiration_date );
        // $creditCard->setCardCode("142");
        $paymentCreditCard = new AnetAPI\PaymentType();
        $paymentCreditCard->setCreditCard( $creditCard );

        // Create the Bill To info for new payment type
        $billto = new AnetAPI\CustomerAddressType();
        $billto->setFirstName( $first_name );
        $billto->setLastName( $last_name );
        $billto->setCompany( $company );
        $billto->setAddress( $address );
        $billto->setCity( $city );
        $billto->setState( $state );
        $billto->setZip( $zip );
        $billto->setCountry( $country );

        // Create a new Customer Payment Profile object
        $paymentprofile = new AnetAPI\CustomerPaymentProfileType();
        $paymentprofile->setCustomerType( $custmer_type );
        $paymentprofile->setBillTo( $billto );
        $paymentprofile->setPayment( $paymentCreditCard );
        $paymentprofile->setDefaultPaymentProfile( true );

        $paymentprofiles[] = $paymentprofile;

        // Assemble the complete transaction request
        $paymentprofilerequest = new AnetAPI\CreateCustomerPaymentProfileRequest();
        $paymentprofilerequest->setMerchantAuthentication( $merchantAuthentication );

        // Add an existing profile id to the request
        $paymentprofilerequest->setCustomerProfileId( $customer_profileid );
        $paymentprofilerequest->setPaymentProfile( $paymentprofile );
        $paymentprofilerequest->setValidationMode("liveMode");

        // Create the controller and get the response
        $controller = new AnetController\CreateCustomerPaymentProfileController($paymentprofilerequest);
        $response = $controller->executeWithApiResponse(\net\authorize\api\constants\ANetEnvironment::SANDBOX);

        if (($response != null) && ($response->getMessages()->getResultCode() == "Ok") ) {
            
            $response = $response->getCustomerPaymentProfileId();

        } else {

            $errorMessages = $response->getMessages()->getMessage();
            $response = "Invalid response :\n" . $errorMessages[0]->getCode() . " " . $errorMessages[0]->getText() . "\n";
            error_log( $response );
        }

        return $response;
    }

    public static function adn_get_customer_payment_profile( $customer_profileid, $payment_profileid )
    {

        define("AUTHORIZENET_LOG_FILE", "phplog");

        // Atlas class autoloader
        require( \env::$paths['methods'] . '/../autoloader_atlas.php' );

        // Load application configuration
        $config = new \Atlas\Config( file_get_contents( \env::$paths['methods']. '/../config.ini' ));
    
        // Vendor path
        require( $config->get( 'paths\vendor' ));

        /* Create a merchantAuthenticationType object with authentication details
        retrieved from the constants file */
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName("84vYBBw6K");
        $merchantAuthentication->setTransactionKey("99Bg86e5D967hAAu");
    
        // Set the transaction's refId
        $refId = 'ref' . time();

        //request requires customerProfileId and customerPaymentProfileId
        $request = new AnetAPI\GetCustomerPaymentProfileRequest();
        $request->setMerchantAuthentication( $merchantAuthentication );
        $request->setRefId( $refId);
        $request->setCustomerProfileId( $customer_profileid );
        $request->setCustomerPaymentProfileId( $payment_profileid );

        $controller = new AnetController\GetCustomerPaymentProfileController($request);
        $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);
        
        $response_array = [];

        if (( $response != null )){
            if ( $response->getMessages()->getResultCode() == "Ok" )
            {   
                $response_array['first_name']      = $response->getPaymentProfile()->getbillTo()->getFirstname();
                $response_array['last_name']       = $response->getPaymentProfile()->getbillTo()->getLastname();
                $response_array['company']         = $response->getPaymentProfile()->getbillTo()->getCompany();
                $response_array['address'] 	       = $response->getPaymentProfile()->getbillTo()->getAddress();
                $response_array['city'] 	       = $response->getPaymentProfile()->getbillTo()->getCity();
                $response_array['state'] 	       = $response->getPaymentProfile()->getbillTo()->getState();
                $response_array['zip'] 	           = $response->getPaymentProfile()->getbillTo()->getZip();
                $response_array['country'] 	       = $response->getPaymentProfile()->getbillTo()->getCountry();
                $response_array['card_number']     = $response->getPaymentProfile()->getPayment()->getCreditCard()->getCardNumber();
                $response_array['expiration_date'] = $response->getPaymentProfile()->getPayment()->getCreditCard()->getExpirationDate();
                $response_array['card_type']       = $response->getPaymentProfile()->getPayment()->getCreditCard()->getCardType();
            }
            else
            {
                $errorMessages = $response->getMessages()->getMessage();
                echo "Response : " . $errorMessages[0]->getCode() . "  " .$errorMessages[0]->getText() . "\n";
            }
        }
            else{
                echo "NULL Response Error";
        }
            return  $response_array;
    }

    public static function adn_update_customer_payment_profile( $customer_profileid, $payment_profileid, $params )
    {
        
        $custmer_type    = $params['custmer_type'];
        $first_name      = $params['first_name'];
        $last_name       = $params['last_name'];
        $company         = $params['company'];
        $address         = $params['address'];
        $city            = $params['city'];
        $state           = $params['state'];
        $zip             = $params['zip'];
        $country         = $params['country'];
        $card_number     = $params['card_number'];
        $expiration_date = $params['expiration_date'];

        define("AUTHORIZENET_LOG_FILE", "phplog");

        // Atlas class autoloader
        require( \env::$paths['methods'] . '/../autoloader_atlas.php' );

        // Load application configuration
        $config = new \Atlas\Config( file_get_contents( \env::$paths['methods']. '/../config.ini' ));

        // Vendor path
        require( $config->get( 'paths\vendor' ));

        /* Create a merchantAuthenticationType object with authentication details
        retrieved from the constants file */
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName("84vYBBw6K");
        $merchantAuthentication->setTransactionKey("99Bg86e5D967hAAu");

        // Set the transaction's refId
        $refId = 'ref' . time();

        //Set profile ids of profile to be updated
        $request = new AnetAPI\UpdateCustomerPaymentProfileRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setCustomerProfileId($customer_profileid);
        $controller = new AnetController\GetCustomerProfileController($request);

        // We're updating the billing address but everything has to be passed in an update
        // For card information you can pass exactly what comes back from an GetCustomerPaymentProfile
        // if you don't need to update that info
        $creditCard = new AnetAPI\CreditCardType();
        $creditCard->setCardNumber( $card_number );
        $creditCard->setExpirationDate( $expiration_date );
        $paymentCreditCard = new AnetAPI\PaymentType();
        $paymentCreditCard->setCreditCard($creditCard);

        // Create the Bill To info for new payment type
        $billto = new AnetAPI\CustomerAddressType();
        $billto->setFirstName( $first_name );
        $billto->setLastName( $last_name );
        $billto->setCompany( $company );
        $billto->setAddress( $address );
        $billto->setCity( $city );
        $billto->setState( $state );
        $billto->setZip( $zip );
        $billto->setCountry( $country );
        
        // Create the Customer Payment Profile object
        $paymentprofile = new AnetAPI\CustomerPaymentProfileExType();
        $paymentprofile->setCustomerPaymentProfileId($payment_profileid);
        $paymentprofile->setCustomerType( $custmer_type );
        $paymentprofile->setBillTo($billto);
        $paymentprofile->setPayment($paymentCreditCard);

        // Submit a UpdatePaymentProfileRequest
        $request->setPaymentProfile( $paymentprofile );

        $controller = new AnetController\UpdateCustomerPaymentProfileController($request);
        $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);
        if (($response != null) && ($response->getMessages()->getResultCode() == "Ok") )
        {
          // echo "Update Customer Payment Profile SUCCESS: " . "\n";
           
           // Update only returns success or fail, if success
           // confirm the update by doing a GetCustomerPaymentProfile
           $getRequest = new AnetAPI\GetCustomerPaymentProfileRequest();
           $getRequest->setMerchantAuthentication($merchantAuthentication);
           $getRequest->setRefId( $refId);
           $getRequest->setCustomerProfileId($customer_profileid);
           $getRequest->setCustomerPaymentProfileId($payment_profileid);
  
           $controller = new AnetController\GetCustomerPaymentProfileController($getRequest);
           $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);
           if(($response != null)){
                if ($response->getMessages()->getResultCode() == "Ok")
                {
                    $response = $response->getPaymentProfile()->getCustomerPaymentProfileId();
                }
                else
                {
                    $errorMessages = $response->getMessages()->getMessage();
                    $response = "Invalid response :\n" . $errorMessages[0]->getCode() . "  " .$errorMessages[0]->getText();
                    error_log( $response );
                }
            }
            else{
   
                $response = "NULL Response Error";
                error_log("NULL Response Error");
            }
  
         }
        else
        {
            $errorMessages = $response->getMessages()->getMessage();
            $response = "Invalid response :\n" . $errorMessages[0]->getCode() . "  " .$errorMessages[0]->getText();
            error_log( $response );
        }
        return $response;
    }

    public static function adn_charge_payment( $profileid, $paymentprofileid, $amount )
    {

        define("AUTHORIZENET_LOG_FILE", "phplog");

        // Atlas class autoloader
        require( \env::$paths['methods'] . '/../autoloader_atlas.php' );

        // Load application configuration
        $config = new \Atlas\Config( file_get_contents( \env::$paths['methods']. '/../config.ini' ));

        // Vendor path
        require( $config->get( 'paths\vendor' ));

        /* Create a merchantAuthenticationType object with authentication details
        retrieved from the constants file */
        $merchantAuthentication = new AnetAPI\MerchantAuthenticationType();
        $merchantAuthentication->setName("84vYBBw6K");
        $merchantAuthentication->setTransactionKey("99Bg86e5D967hAAu");
        
        // Set the transaction's refId
        $refId = 'ref' . time();

        $profileToCharge = new AnetAPI\CustomerProfilePaymentType();
        $profileToCharge->setCustomerProfileId($profileid);
        $paymentProfile = new AnetAPI\PaymentProfileType();
        $paymentProfile->setPaymentProfileId($paymentprofileid);
        $profileToCharge->setPaymentProfile($paymentProfile);

        $transactionRequestType = new AnetAPI\TransactionRequestType();
        $transactionRequestType->setTransactionType( "authCaptureTransaction"); 
        $transactionRequestType->setAmount($amount);
        $transactionRequestType->setProfile($profileToCharge);

        $request = new AnetAPI\CreateTransactionRequest();
        $request->setMerchantAuthentication($merchantAuthentication);
        $request->setRefId( $refId);
        $request->setTransactionRequest( $transactionRequestType);
        $controller = new AnetController\CreateTransactionController($request);
        $response = $controller->executeWithApiResponse( \net\authorize\api\constants\ANetEnvironment::SANDBOX);

        if ($response != null)
        {
        if($response->getMessages()->getResultCode() == "Ok")
        {
            $tresponse = $response->getTransactionResponse();
            
            if ($tresponse != null && $tresponse->getMessages() != null)   
            {
            echo " Transaction Response code : " . $tresponse->getResponseCode() . "\n";
            echo  "Charge Customer Profile APPROVED  :" . "\n";
            echo " Charge Customer Profile AUTH CODE : " . $tresponse->getAuthCode() . "\n";
            echo " Charge Customer Profile TRANS ID  : " . $tresponse->getTransId() . "\n";
            echo " Code : " . $tresponse->getMessages()[0]->getCode() . "\n"; 
                echo " Description : " . $tresponse->getMessages()[0]->getDescription() . "\n";
                $response = $tresponse->getMessages()[0]->getDescription();
            }
            else
            {
            echo "Transaction Failed \n";
            if($tresponse->getErrors() != null)
            {
                echo " Error code  : " . $tresponse->getErrors()[0]->getErrorCode() . "\n";
                echo " Error message : " . $tresponse->getErrors()[0]->getErrorText() . "\n";            
            }
            }
        }
        else
        {
            echo "Transaction Failed \n";
            $tresponse = $response->getTransactionResponse();
            if($tresponse != null && $tresponse->getErrors() != null)
            {
            echo " Error code  : " . $tresponse->getErrors()[0]->getErrorCode() . "\n";
            echo " Error message : " . $tresponse->getErrors()[0]->getErrorText() . "\n";                      
            }
            else
            {
            echo " Error code  : " . $response->getMessages()->getMessage()[0]->getCode() . "\n";
            echo " Error message : " . $response->getMessages()->getMessage()[0]->getText() . "\n";
            }
        }
        }
        else
        {
            echo  "No response returned \n";
        }

        return $response;
    }

    public static function card_type( $card_number )
    {
        $card_number = preg_replace('/[^\d]/', '', $card_number);
   
        if ( preg_match('/^3[47][0-9]{13}$/', $card_number))
        {
            return 'American Express';
        }
        elseif ( preg_match('/^3(?:0[0-5]|[68][0-9])[0-9]{11}$/', $card_number))
        {
            return 'Diners Club';
        }
        elseif ( preg_match('/^6(?:011|5[0-9][0-9])[0-9]{12}$/', $card_number))
        {
            return 'Discover';
        }                       
        elseif (preg_match('/^(?:2131|1800|35\d{3})/', $card_number))
        { 
            return 'JCB';
        }
        elseif ( preg_match('/^5[1-5][0-9]{14}$/', $card_number))
        {
            return 'Mastercard';
        }
        elseif ( preg_match('/^4[0-9]{12}(?:[0-9]{3})?$/', $card_number))
        {
            return 'Visa';
        }
        else
        {
            return '';
        }
    }

    
}

?>