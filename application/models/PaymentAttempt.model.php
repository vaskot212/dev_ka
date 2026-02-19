<?php

require_once MODELS_PATH . 'App.model.php';

class PaymentAttemptModel extends AppModel {

    var $primaryKey = 'id';
    var $table = 'gz_rental_car_payment_attempts';

    var $schema = array(
        array('name' => 'id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'attempt_ref', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'provider', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'status', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'booking_id', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'created_at', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'expires_at', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'paid_at', 'type' => 'int', 'default' => ':NULL'),
        array('name' => 'currency', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'payment_plan', 'type' => 'varchar', 'default' => ':NULL'),

        array('name' => 'amount_to_charge', 'type' => 'float', 'default' => 0),
        array('name' => 'rental_subtotal', 'type' => 'float', 'default' => 0),
        array('name' => 'extras_subtotal', 'type' => 'float', 'default' => 0),
        array('name' => 'promo_discount', 'type' => 'float', 'default' => 0),
        array('name' => 'payment_plan_discount', 'type' => 'float', 'default' => 0),
        array('name' => 'total_final', 'type' => 'float', 'default' => 0),

        array('name' => 'provider_ref', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'error_message', 'type' => 'varchar', 'default' => ':NULL'),
        array('name' => 'payload_json', 'type' => 'text', 'default' => ':NULL'),
    );

		/**
		 * Secure random attempt ref (12 chars A-Z0-9)
		 */
		private function generateAttemptRef($len = 12)
		{
			$chars = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
			$out = '';
			for ($i = 0; $i < $len; $i++) {
				$out .= $chars[random_int(0, strlen($chars) - 1)];
			}
			return $out;
		}

		/**
		 * Create a new payment attempt row (pending)
		 * Returns: inserted row (including id + attempt_ref) or throws Exception
		 */
		public function createAttempt(array $data)
		{
			// Ensure unique attempt_ref (retry a few times)
			for ($tries = 0; $tries < 8; $tries++) {
				$ref = $this->generateAttemptRef(12);

				$exists = $this->from($this->getTable())
					->where('attempt_ref', $ref)
					->fetch();

				if (!empty($exists)) {
					continue;
				}

				$data['attempt_ref'] = $ref;

				// insert
				$id = parent::save($data);

				// return the inserted row
				return $this->from($this->getTable())
					->where('id', (int)$id)
					->fetch();
			}

			throw new Exception('Could not generate unique attempt_ref');
		}

		public function findByAttemptRef($attemptRef)
		{
			return $this->from($this->getTable())
				->where('attempt_ref', (string)$attemptRef)
				->fetch();
		}
		
		public function findByProviderRef($providerRef)
{
    if ($providerRef === null || $providerRef === '') {
        return null;
    }

    return $this->from($this->getTable())
        ->where('provider_ref', (string)$providerRef)
        ->fetch();
}


	
	
	public function updateByAttemptRef($attemptRef, array $data)
{
    $attemptRef = (string)$attemptRef;
    if ($attemptRef === '' || empty($data)) {
        return 0;
    }

    // Χρησιμοποιεί το core UpdateQuery που επιστρέφει rowCount
    $q = new UpdateQuery($this, $this->getTable());
    $q->set($data)->where('attempt_ref', $attemptRef);

    $affected = $q->execute(); // int rowCount ή false
    return $affected ? (int)$affected : 0;
}


}
