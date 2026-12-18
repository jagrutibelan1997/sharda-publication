<?php
/**
 * AI Provider Interface and Base Definitions.
 *
 * @package AI_Site_Architect
 */

namespace AISiteArchitect;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Interface AI_Provider_Interface
 */
interface AI_Provider_Interface {

	/**
	 * Send prompt to the AI provider and return structured completion.
	 *
	 * @param string $prompt User prompt.
	 * @param string $system_prompt System prompt instructions.
	 * @param array  $options Additional options (model, temperature, max_tokens).
	 * @return array Array with success (bool), text (string), raw (mixed), tokens (int), error (string).
	 */
	public function generate( $prompt, $system_prompt = '', $options = array() );

	/**
	 * Test connection and validate API credentials.
	 *
	 * @return array Array with success (bool) and message (string).
	 */
	public function test_connection();
}
