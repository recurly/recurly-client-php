<?php
/**
 * This file is automatically created by Recurly's OpenAPI generation process
 * and thus any edits you make by hand will be lost. If you wish to make a
 * change to this file, please create a Github issue explaining the changes you
 * need and we will usher them to the appropriate places.
 */
namespace Recurly;

class Client extends BaseClient
{
    /**
     * The Recurly openapi spec version that this client library was generated for.
     *
     * @return string The openapi spec version
     */
    protected function apiVersion(): string
    {
        return "v2021-02-25";
    }

  
    /**
     * List sites
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['state'] (string): Filter by state.
     *
     * @return \Recurly\Pager A list of sites.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_sites
     */
    public function listSites(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/sites", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch a site
     *
     * @param string $site_id Site ID or subdomain. For ID no prefix is used e.g. `e28zov4fw0v2`. For subdomain use prefix `subdomain-`, e.g. `subdomain-recurly`.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Site A site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_site
     */
    public function getSite(string $site_id, array $options = []): \Recurly\Resources\Site
    {
        $path = $this->interpolatePath("/sites/{site_id}", ['site_id' => $site_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List a site's accounts
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['email'] (string): Filter for accounts with this exact email address. A blank value will return accounts with both `null` and `""` email addresses. Note that multiple accounts can share one email address.
     * - $options['params']['subscriber'] (bool): Filter for accounts with or without a subscription in the `active`,
     *        `canceled`, or `future` state.
     * - $options['params']['past_due'] (string): Filter for accounts with an invoice in the `past_due` state.
     *
     * @return \Recurly\Pager A list of the site's accounts.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_accounts
     */
    public function listAccounts(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create an account
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Account An account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_account
     */
    public function createAccount(array $body, array $options = []): \Recurly\Resources\Account
    {
        $path = $this->interpolatePath("/accounts", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Account An account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_account
     */
    public function getAccount(string $account_id, array $options = []): \Recurly\Resources\Account
    {
        $path = $this->interpolatePath("/accounts/{account_id}", ['account_id' => $account_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Account An account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_account
     */
    public function updateAccount(string $account_id, array $body, array $options = []): \Recurly\Resources\Account
    {
        $path = $this->interpolatePath("/accounts/{account_id}", ['account_id' => $account_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Deactivate an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['redact'] (bool): Permanently removes all personally identifiable information (PII) from this account after it has been deactivated, to fulfill a data subject's right to erasure under GDPR and similar privacy regulations (e.g. CCPA). Cannot be undone.
     *
     * @return \Recurly\Resources\Account An account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/deactivate_account
     */
    public function deactivateAccount(string $account_id, array $options = []): \Recurly\Resources\Account
    {
        $path = $this->interpolatePath("/accounts/{account_id}", ['account_id' => $account_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Redact an account (GDPR Right to Erasure)
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Account Account has been accepted for redaction and will be processed asynchronously.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/redact_account
     */
    public function redactAccount(string $account_id, array $options = []): \Recurly\Resources\Account
    {
        $path = $this->interpolatePath("/accounts/{account_id}/redact", ['account_id' => $account_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Fetch an account's acquisition data
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\AccountAcquisition An account's acquisition data.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_account_acquisition
     */
    public function getAccountAcquisition(string $account_id, array $options = []): \Recurly\Resources\AccountAcquisition
    {
        $path = $this->interpolatePath("/accounts/{account_id}/acquisition", ['account_id' => $account_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an account's acquisition data
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\AccountAcquisition An account's updated acquisition data.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_account_acquisition
     */
    public function updateAccountAcquisition(string $account_id, array $body, array $options = []): \Recurly\Resources\AccountAcquisition
    {
        $path = $this->interpolatePath("/accounts/{account_id}/acquisition", ['account_id' => $account_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Remove an account's acquisition data
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\EmptyResource Acquisition data was succesfully deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_account_acquisition
     */
    public function removeAccountAcquisition(string $account_id, array $options = []): \Recurly\EmptyResource
    {
        $path = $this->interpolatePath("/accounts/{account_id}/acquisition", ['account_id' => $account_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Reactivate an inactive account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Account An account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/reactivate_account
     */
    public function reactivateAccount(string $account_id, array $options = []): \Recurly\Resources\Account
    {
        $path = $this->interpolatePath("/accounts/{account_id}/reactivate", ['account_id' => $account_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Fetch an account's balance and past due status
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\AccountBalance An account's balance.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_account_balance
     */
    public function getAccountBalance(string $account_id, array $options = []): \Recurly\Resources\AccountBalance
    {
        $path = $this->interpolatePath("/accounts/{account_id}/balance", ['account_id' => $account_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Fetch an account's billing information
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\BillingInfo An account's billing information.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_billing_info
     */
    public function getBillingInfo(string $account_id, array $options = []): \Recurly\Resources\BillingInfo
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_info", ['account_id' => $account_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Set an account's billing information
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\BillingInfo Updated billing information.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_billing_info
     */
    public function updateBillingInfo(string $account_id, array $body, array $options = []): \Recurly\Resources\BillingInfo
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_info", ['account_id' => $account_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Remove an account's billing information
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\EmptyResource Billing information deleted
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_billing_info
     */
    public function removeBillingInfo(string $account_id, array $options = []): \Recurly\EmptyResource
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_info", ['account_id' => $account_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Verify an account's credit card billing information
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Transaction Transaction information from verify.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/verify_billing_info
     */
    public function verifyBillingInfo(string $account_id, array $body = [], array $options = []): \Recurly\Resources\Transaction
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_info/verify", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Verify an account's credit card billing cvv
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Transaction Transaction information from verify.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/verify_billing_info_cvv
     */
    public function verifyBillingInfoCvv(string $account_id, array $body, array $options = []): \Recurly\Resources\Transaction
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_info/verify_cvv", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Get the list of billing information associated with an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of the the billing information for an account's
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_billing_infos
     */
    public function listBillingInfos(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_infos", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Add new billing information on an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\BillingInfo Updated billing information.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_billing_info
     */
    public function createBillingInfo(string $account_id, array $body, array $options = []): \Recurly\Resources\BillingInfo
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_infos", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a billing info
     *
     * @param string $account_id      Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $billing_info_id Billing Info ID. Can ONLY be used for sites utilizing the Wallet feature.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\BillingInfo A billing info.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_a_billing_info
     */
    public function getABillingInfo(string $account_id, string $billing_info_id, array $options = []): \Recurly\Resources\BillingInfo
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_infos/{billing_info_id}", ['account_id' => $account_id, 'billing_info_id' => $billing_info_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an account's billing information
     *
     * @param string $account_id      Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $billing_info_id Billing Info ID. Can ONLY be used for sites utilizing the Wallet feature.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\BillingInfo Updated billing information.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_a_billing_info
     */
    public function updateABillingInfo(string $account_id, string $billing_info_id, array $body, array $options = []): \Recurly\Resources\BillingInfo
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_infos/{billing_info_id}", ['account_id' => $account_id, 'billing_info_id' => $billing_info_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Remove an account's billing information
     *
     * @param string $account_id      Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $billing_info_id Billing Info ID. Can ONLY be used for sites utilizing the Wallet feature.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\EmptyResource Billing information deleted
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_a_billing_info
     */
    public function removeABillingInfo(string $account_id, string $billing_info_id, array $options = []): \Recurly\EmptyResource
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_infos/{billing_info_id}", ['account_id' => $account_id, 'billing_info_id' => $billing_info_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Verify a billing information's credit card
     *
     * @param string $account_id      Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $billing_info_id Billing Info ID. Can ONLY be used for sites utilizing the Wallet feature.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Transaction Transaction information from verify.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/verify_billing_infos
     */
    public function verifyBillingInfos(string $account_id, string $billing_info_id, array $body = [], array $options = []): \Recurly\Resources\Transaction
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_infos/{billing_info_id}/verify", ['account_id' => $account_id, 'billing_info_id' => $billing_info_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Verify a billing information's credit card cvv
     *
     * @param string $account_id      Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $billing_info_id Billing Info ID. Can ONLY be used for sites utilizing the Wallet feature.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Transaction Transaction information from verify.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/verify_billing_infos_cvv
     */
    public function verifyBillingInfosCvv(string $account_id, string $billing_info_id, array $body, array $options = []): \Recurly\Resources\Transaction
    {
        $path = $this->interpolatePath("/accounts/{account_id}/billing_infos/{billing_info_id}/verify_cvv", ['account_id' => $account_id, 'billing_info_id' => $billing_info_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List the coupon redemptions for an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['state'] (string): Filter by state.
     *
     * @return \Recurly\Pager A list of the the coupon redemptions on an account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_coupon_redemptions
     */
    public function listAccountCouponRedemptions(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/coupon_redemptions", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List the coupon redemptions that are active on an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Pager Active coupon redemptions on an account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_active_coupon_redemptions
     */
    public function listActiveCouponRedemptions(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/coupon_redemptions/active", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Generate an active coupon redemption on an account or subscription
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\CouponRedemption Returns the new coupon redemption.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_coupon_redemption
     */
    public function createCouponRedemption(string $account_id, array $body, array $options = []): \Recurly\Resources\CouponRedemption
    {
        $path = $this->interpolatePath("/accounts/{account_id}/coupon_redemptions/active", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Delete the active coupon redemption from an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\CouponRedemption Coupon redemption deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_coupon_redemption
     */
    public function removeCouponRedemption(string $account_id, array $options = []): \Recurly\Resources\CouponRedemption
    {
        $path = $this->interpolatePath("/accounts/{account_id}/coupon_redemptions/active", ['account_id' => $account_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Show the coupon redemption
     *
     * @param string $account_id           Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $coupon_redemption_id Coupon Redemption ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options              Associative array of optional parameters
     *
     * @return \Recurly\Resources\CouponRedemption A coupon redemption.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_coupon_redemption
     */
    public function getCouponRedemption(string $account_id, string $coupon_redemption_id, array $options = []): \Recurly\Resources\CouponRedemption
    {
        $path = $this->interpolatePath("/accounts/{account_id}/coupon_redemptions/{coupon_redemption_id}", ['account_id' => $account_id, 'coupon_redemption_id' => $coupon_redemption_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Delete the coupon redemption
     *
     * @param string $account_id           Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $coupon_redemption_id Coupon Redemption ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options              Associative array of optional parameters
     *
     * @return \Recurly\Resources\CouponRedemption Coupon redemption deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_coupon_redemption_by_id
     */
    public function removeCouponRedemptionById(string $account_id, string $coupon_redemption_id, array $options = []): \Recurly\Resources\CouponRedemption
    {
        $path = $this->interpolatePath("/accounts/{account_id}/coupon_redemptions/{coupon_redemption_id}", ['account_id' => $account_id, 'coupon_redemption_id' => $coupon_redemption_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List an account's credit payments
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of the account's credit payments.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_credit_payments
     */
    public function listAccountCreditPayments(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/credit_payments", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List external accounts for an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Pager A list of external accounts on an account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_external_account
     */
    public function listAccountExternalAccount(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/external_accounts", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create an external account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalAccount A representation of the created external_account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_account_external_account
     */
    public function createAccountExternalAccount(string $account_id, array $body, array $options = []): \Recurly\Resources\ExternalAccount
    {
        $path = $this->interpolatePath("/accounts/{account_id}/external_accounts", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Get an external account for an account
     *
     * @param string $account_id          Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $external_account_id External account ID, e.g. `s28zov4fw0cb`.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalAccount A external account on an account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_account_external_account
     */
    public function getAccountExternalAccount(string $account_id, string $external_account_id, array $options = []): \Recurly\Resources\ExternalAccount
    {
        $path = $this->interpolatePath("/accounts/{account_id}/external_accounts/{external_account_id}", ['account_id' => $account_id, 'external_account_id' => $external_account_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an external account
     *
     * @param string $account_id          Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $external_account_id External account ID, e.g. `s28zov4fw0cb`.
     * @param array  $body                The body of the request.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalAccount A representation of the updated external_account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_account_external_account
     */
    public function updateAccountExternalAccount(string $account_id, string $external_account_id, array $body, array $options = []): \Recurly\Resources\ExternalAccount
    {
        $path = $this->interpolatePath("/accounts/{account_id}/external_accounts/{external_account_id}", ['account_id' => $account_id, 'external_account_id' => $external_account_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Delete an external account for an account
     *
     * @param string $account_id          Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $external_account_id External account ID, e.g. `s28zov4fw0cb`.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalAccount Successful Delete
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/delete_account_external_account
     */
    public function deleteAccountExternalAccount(string $account_id, string $external_account_id, array $options = []): \Recurly\Resources\ExternalAccount
    {
        $path = $this->interpolatePath("/accounts/{account_id}/external_accounts/{external_account_id}", ['account_id' => $account_id, 'external_account_id' => $external_account_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List the external invoices on an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     *
     * @return \Recurly\Pager A list of the the external_invoices on an account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_external_invoices
     */
    public function listAccountExternalInvoices(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/external_invoices", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List an account's invoices
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['state'] (string): Invoice state.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['type'] (string): Filter by type when:
     *        - `type=charge`, only charge invoices will be returned.
     *        - `type=credit`, only credit invoices will be returned.
     *        - `type=non-legacy`, only charge and credit invoices will be returned.
     *        - `type=legacy`, only legacy invoices will be returned.
     *
     * @return \Recurly\Pager A list of the account's invoices.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_invoices
     */
    public function listAccountInvoices(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/invoices", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create an invoice for pending line items
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns the new invoices.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_invoice
     */
    public function createInvoice(string $account_id, array $body, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/accounts/{account_id}/invoices", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Preview new invoice for pending line items
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns the invoice previews.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/preview_invoice
     */
    public function previewInvoice(string $account_id, array $body, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/accounts/{account_id}/invoices/preview", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List an account's line items
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['original'] (string): Filter by original field.
     * - $options['params']['state'] (string): Filter by state field.
     * - $options['params']['type'] (string): Filter by type field.
     *
     * @return \Recurly\Pager A list of the account's line items.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_line_items
     */
    public function listAccountLineItems(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/line_items", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a new line item for the account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\LineItem Returns the new line item.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_line_item
     */
    public function createLineItem(string $account_id, array $body, array $options = []): \Recurly\Resources\LineItem
    {
        $path = $this->interpolatePath("/accounts/{account_id}/line_items", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List an account's notes
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     *
     * @return \Recurly\Pager A list of an account's notes.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_notes
     */
    public function listAccountNotes(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/notes", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create an account note
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\AccountNote An account note.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_account_note
     */
    public function createAccountNote(string $account_id, array $body, array $options = []): \Recurly\Resources\AccountNote
    {
        $path = $this->interpolatePath("/accounts/{account_id}/notes", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch an account note
     *
     * @param string $account_id      Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $account_note_id Account Note ID.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\AccountNote An account note.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_account_note
     */
    public function getAccountNote(string $account_id, string $account_note_id, array $options = []): \Recurly\Resources\AccountNote
    {
        $path = $this->interpolatePath("/accounts/{account_id}/notes/{account_note_id}", ['account_id' => $account_id, 'account_note_id' => $account_note_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Delete an account note
     *
     * @param string $account_id      Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $account_note_id Account Note ID.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\EmptyResource Account note deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_account_note
     */
    public function removeAccountNote(string $account_id, string $account_note_id, array $options = []): \Recurly\EmptyResource
    {
        $path = $this->interpolatePath("/accounts/{account_id}/notes/{account_note_id}", ['account_id' => $account_id, 'account_note_id' => $account_note_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Fetch a list of an account's shipping addresses
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of an account's shipping addresses.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_shipping_addresses
     */
    public function listShippingAddresses(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/shipping_addresses", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a new shipping address for the account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\ShippingAddress Returns the new shipping address.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_shipping_address
     */
    public function createShippingAddress(string $account_id, array $body, array $options = []): \Recurly\Resources\ShippingAddress
    {
        $path = $this->interpolatePath("/accounts/{account_id}/shipping_addresses", ['account_id' => $account_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch an account's shipping address
     *
     * @param string $account_id          Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $shipping_address_id Shipping Address ID.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ShippingAddress A shipping address.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_shipping_address
     */
    public function getShippingAddress(string $account_id, string $shipping_address_id, array $options = []): \Recurly\Resources\ShippingAddress
    {
        $path = $this->interpolatePath("/accounts/{account_id}/shipping_addresses/{shipping_address_id}", ['account_id' => $account_id, 'shipping_address_id' => $shipping_address_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an account's shipping address
     *
     * @param string $account_id          Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $shipping_address_id Shipping Address ID.
     * @param array  $body                The body of the request.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ShippingAddress The updated shipping address.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_shipping_address
     */
    public function updateShippingAddress(string $account_id, string $shipping_address_id, array $body, array $options = []): \Recurly\Resources\ShippingAddress
    {
        $path = $this->interpolatePath("/accounts/{account_id}/shipping_addresses/{shipping_address_id}", ['account_id' => $account_id, 'shipping_address_id' => $shipping_address_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Remove an account's shipping address
     *
     * @param string $account_id          Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param string $shipping_address_id Shipping Address ID.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\EmptyResource Shipping address deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_shipping_address
     */
    public function removeShippingAddress(string $account_id, string $shipping_address_id, array $options = []): \Recurly\EmptyResource
    {
        $path = $this->interpolatePath("/accounts/{account_id}/shipping_addresses/{shipping_address_id}", ['account_id' => $account_id, 'shipping_address_id' => $shipping_address_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List an account's subscriptions
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['state'] (string): Filter by state.
     *        
     *        - When `state=active`, `state=canceled`, `state=expired`, or `state=future`, subscriptions with states that match the query and only those subscriptions will be returned.
     *        - When `state=in_trial`, only subscriptions that have a trial_started_at date earlier than now and a trial_ends_at date later than now will be returned.
     *        - When `state=live`, only subscriptions that are in an active, canceled, or future state or are in trial will be returned.
     *
     * @return \Recurly\Pager A list of the account's subscriptions.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_subscriptions
     */
    public function listAccountSubscriptions(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/subscriptions", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List an account's transactions
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['type'] (string): Filter by type field. The value `payment` will return both `purchase` and `capture` transactions.
     * - $options['params']['success'] (string): Filter by success field.
     *
     * @return \Recurly\Pager A list of the account's transactions.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_transactions
     */
    public function listAccountTransactions(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/transactions", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List an account's child accounts
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['email'] (string): Filter for accounts with this exact email address. A blank value will return accounts with both `null` and `""` email addresses. Note that multiple accounts can share one email address.
     * - $options['params']['subscriber'] (bool): Filter for accounts with or without a subscription in the `active`,
     *        `canceled`, or `future` state.
     * - $options['params']['past_due'] (string): Filter for accounts with an invoice in the `past_due` state.
     *
     * @return \Recurly\Pager A list of an account's child accounts.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_child_accounts
     */
    public function listChildAccounts(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/accounts", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List a site's account acquisition data
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of the site's account acquisition data.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_acquisition
     */
    public function listAccountAcquisition(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/acquisitions", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List a site's coupons
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of the site's coupons.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_coupons
     */
    public function listCoupons(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/coupons", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a new coupon
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Coupon A new coupon.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_coupon
     */
    public function createCoupon(array $body, array $options = []): \Recurly\Resources\Coupon
    {
        $path = $this->interpolatePath("/coupons", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a coupon
     *
     * @param string $coupon_id Coupon ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-10off`.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\Coupon A coupon.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_coupon
     */
    public function getCoupon(string $coupon_id, array $options = []): \Recurly\Resources\Coupon
    {
        $path = $this->interpolatePath("/coupons/{coupon_id}", ['coupon_id' => $coupon_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an active coupon
     *
     * @param string $coupon_id Coupon ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-10off`.
     * @param array  $body      The body of the request.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\Coupon The updated coupon.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_coupon
     */
    public function updateCoupon(string $coupon_id, array $body, array $options = []): \Recurly\Resources\Coupon
    {
        $path = $this->interpolatePath("/coupons/{coupon_id}", ['coupon_id' => $coupon_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Expire a coupon
     *
     * @param string $coupon_id Coupon ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-10off`.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\Coupon The expired Coupon
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/deactivate_coupon
     */
    public function deactivateCoupon(string $coupon_id, array $options = []): \Recurly\Resources\Coupon
    {
        $path = $this->interpolatePath("/coupons/{coupon_id}", ['coupon_id' => $coupon_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Generate unique coupon codes
     *
     * @param string $coupon_id Coupon ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-10off`.
     * @param array  $body      The body of the request.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\UniqueCouponCodeParams A set of parameters that can be passed to the `list_unique_coupon_codes`
endpoint to obtain only the newly generated `UniqueCouponCodes`.

     * @link https://developers.recurly.com/api/v2021-02-25#operation/generate_unique_coupon_codes
     */
    public function generateUniqueCouponCodes(string $coupon_id, array $body, array $options = []): \Recurly\Resources\UniqueCouponCodeParams
    {
        $path = $this->interpolatePath("/coupons/{coupon_id}/generate", ['coupon_id' => $coupon_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Generate unique coupon codes synchronously
     *
     * @param string $coupon_id Coupon ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-10off`.
     * @param array  $body      The body of the request.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\UniqueCouponCodeGenerationResponse The newly generated unique coupon codes.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/generate_unique_coupon_codes_sync
     */
    public function generateUniqueCouponCodesSync(string $coupon_id, array $body, array $options = []): \Recurly\Resources\UniqueCouponCodeGenerationResponse
    {
        $path = $this->interpolatePath("/coupons/{coupon_id}/generate_sync", ['coupon_id' => $coupon_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Restore an inactive coupon
     *
     * @param string $coupon_id Coupon ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-10off`.
     * @param array  $body      The body of the request.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\Coupon The restored coupon.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/restore_coupon
     */
    public function restoreCoupon(string $coupon_id, array $body, array $options = []): \Recurly\Resources\Coupon
    {
        $path = $this->interpolatePath("/coupons/{coupon_id}/restore", ['coupon_id' => $coupon_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * List unique coupon codes associated with a bulk coupon
     *
     * @param string $coupon_id Coupon ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-10off`.
     * @param array  $options   Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['redeemed'] (string): Filter unique coupon codes by redemption status. `true` for redeemed, `false` for not redeemed.
     *
     * @return \Recurly\Pager A list of unique coupon codes that were generated
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_unique_coupon_codes
     */
    public function listUniqueCouponCodes(string $coupon_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/coupons/{coupon_id}/unique_coupon_codes", ['coupon_id' => $coupon_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List a site's credit payments
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of the site's credit payments.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_credit_payments
     */
    public function listCreditPayments(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/credit_payments", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch a credit payment
     *
     * @param string $credit_payment_id Credit Payment ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options           Associative array of optional parameters
     *
     * @return \Recurly\Resources\CreditPayment A credit payment.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_credit_payment
     */
    public function getCreditPayment(string $credit_payment_id, array $options = []): \Recurly\Resources\CreditPayment
    {
        $path = $this->interpolatePath("/credit_payments/{credit_payment_id}", ['credit_payment_id' => $credit_payment_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List a site's custom field definitions
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['related_type'] (string): Filter by related type.
     *
     * @return \Recurly\Pager A list of the site's custom field definitions.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_custom_field_definitions
     */
    public function listCustomFieldDefinitions(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/custom_field_definitions", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch an custom field definition
     *
     * @param string $custom_field_definition_id Custom Field Definition ID
     * @param array  $options                    Associative array of optional parameters
     *
     * @return \Recurly\Resources\CustomFieldDefinition A custom field definition.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_custom_field_definition
     */
    public function getCustomFieldDefinition(string $custom_field_definition_id, array $options = []): \Recurly\Resources\CustomFieldDefinition
    {
        $path = $this->interpolatePath("/custom_field_definitions/{custom_field_definition_id}", ['custom_field_definition_id' => $custom_field_definition_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Create a new general ledger account
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\GeneralLedgerAccount A new general ledger account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_general_ledger_account
     */
    public function createGeneralLedgerAccount(array $body, array $options = []): \Recurly\Resources\GeneralLedgerAccount
    {
        $path = $this->interpolatePath("/general_ledger_accounts", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List a site's general ledger accounts
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['account_type'] (string): General Ledger Account type by which to filter the response.
     *
     * @return \Recurly\Pager A list of the site's general ledger accounts.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_general_ledger_accounts
     */
    public function listGeneralLedgerAccounts(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/general_ledger_accounts", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch a general ledger account
     *
     * @param string $general_ledger_account_id General Ledger Account ID
     * @param array  $options                   Associative array of optional parameters
     *
     * @return \Recurly\Resources\GeneralLedgerAccount A general ledger account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_general_ledger_account
     */
    public function getGeneralLedgerAccount(string $general_ledger_account_id, array $options = []): \Recurly\Resources\GeneralLedgerAccount
    {
        $path = $this->interpolatePath("/general_ledger_accounts/{general_ledger_account_id}", ['general_ledger_account_id' => $general_ledger_account_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update a general ledger account
     *
     * @param string $general_ledger_account_id General Ledger Account ID
     * @param array  $body                      The body of the request.
     * @param array  $options                   Associative array of optional parameters
     *
     * @return \Recurly\Resources\GeneralLedgerAccount The updated general ledger account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_general_ledger_account
     */
    public function updateGeneralLedgerAccount(string $general_ledger_account_id, array $body, array $options = []): \Recurly\Resources\GeneralLedgerAccount
    {
        $path = $this->interpolatePath("/general_ledger_accounts/{general_ledger_account_id}", ['general_ledger_account_id' => $general_ledger_account_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Get a single Performance Obligation.
     *
     * @param string $performance_obligation_id Performance Obligation id.
     * @param array  $options                   Associative array of optional parameters
     *
     * @return \Recurly\Resources\PerformanceObligation A single Performance Obligation.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_performance_obligation
     */
    public function getPerformanceObligation(string $performance_obligation_id, array $options = []): \Recurly\Resources\PerformanceObligation
    {
        $path = $this->interpolatePath("/performance_obligations/{performance_obligation_id}", ['performance_obligation_id' => $performance_obligation_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Get a site's Performance Obligations
     *
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Pager A list of Performance Obligations.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_performance_obligations
     */
    public function getPerformanceObligations(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/performance_obligations", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List an invoice template's associated accounts
     *
     * @param string $invoice_template_id Invoice template ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options             Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['email'] (string): Filter for accounts with this exact email address. A blank value will return accounts with both `null` and `""` email addresses. Note that multiple accounts can share one email address.
     * - $options['params']['subscriber'] (bool): Filter for accounts with or without a subscription in the `active`,
     *        `canceled`, or `future` state.
     * - $options['params']['past_due'] (string): Filter for accounts with an invoice in the `past_due` state.
     *
     * @return \Recurly\Pager A list of an invoice template's associated accounts.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_invoice_template_accounts
     */
    public function listInvoiceTemplateAccounts(string $invoice_template_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/invoice_templates/{invoice_template_id}/accounts", ['invoice_template_id' => $invoice_template_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List a site's items
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['state'] (string): Filter by state.
     *
     * @return \Recurly\Pager A list of the site's items.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_items
     */
    public function listItems(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/items", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a new item
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Item A new item.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_item
     */
    public function createItem(array $body, array $options = []): \Recurly\Resources\Item
    {
        $path = $this->interpolatePath("/items", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch an item
     *
     * @param string $item_id Item ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-red`.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Item An item.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_item
     */
    public function getItem(string $item_id, array $options = []): \Recurly\Resources\Item
    {
        $path = $this->interpolatePath("/items/{item_id}", ['item_id' => $item_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an active item
     *
     * @param string $item_id Item ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-red`.
     * @param array  $body    The body of the request.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Item The updated item.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_item
     */
    public function updateItem(string $item_id, array $body, array $options = []): \Recurly\Resources\Item
    {
        $path = $this->interpolatePath("/items/{item_id}", ['item_id' => $item_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Deactivate an item
     *
     * @param string $item_id Item ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-red`.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Item An item.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/deactivate_item
     */
    public function deactivateItem(string $item_id, array $options = []): \Recurly\Resources\Item
    {
        $path = $this->interpolatePath("/items/{item_id}", ['item_id' => $item_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Reactivate an inactive item
     *
     * @param string $item_id Item ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-red`.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Item An item.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/reactivate_item
     */
    public function reactivateItem(string $item_id, array $options = []): \Recurly\Resources\Item
    {
        $path = $this->interpolatePath("/items/{item_id}/reactivate", ['item_id' => $item_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * List a site's measured units
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['state'] (string): Filter by state.
     *
     * @return \Recurly\Pager A list of the site's measured units.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_measured_unit
     */
    public function listMeasuredUnit(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/measured_units", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a new measured unit
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\MeasuredUnit A new measured unit.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_measured_unit
     */
    public function createMeasuredUnit(array $body, array $options = []): \Recurly\Resources\MeasuredUnit
    {
        $path = $this->interpolatePath("/measured_units", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a measured unit
     *
     * @param string $measured_unit_id Measured unit ID or name. For ID no prefix is used e.g. `e28zov4fw0v2`. For name use prefix `name-`, e.g. `name-Storage`.
     * @param array  $options          Associative array of optional parameters
     *
     * @return \Recurly\Resources\MeasuredUnit An item.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_measured_unit
     */
    public function getMeasuredUnit(string $measured_unit_id, array $options = []): \Recurly\Resources\MeasuredUnit
    {
        $path = $this->interpolatePath("/measured_units/{measured_unit_id}", ['measured_unit_id' => $measured_unit_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update a measured unit
     *
     * @param string $measured_unit_id Measured unit ID or name. For ID no prefix is used e.g. `e28zov4fw0v2`. For name use prefix `name-`, e.g. `name-Storage`.
     * @param array  $body             The body of the request.
     * @param array  $options          Associative array of optional parameters
     *
     * @return \Recurly\Resources\MeasuredUnit The updated measured_unit.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_measured_unit
     */
    public function updateMeasuredUnit(string $measured_unit_id, array $body, array $options = []): \Recurly\Resources\MeasuredUnit
    {
        $path = $this->interpolatePath("/measured_units/{measured_unit_id}", ['measured_unit_id' => $measured_unit_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Remove a measured unit
     *
     * @param string $measured_unit_id Measured unit ID or name. For ID no prefix is used e.g. `e28zov4fw0v2`. For name use prefix `name-`, e.g. `name-Storage`.
     * @param array  $options          Associative array of optional parameters
     *
     * @return \Recurly\Resources\MeasuredUnit A measured unit.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_measured_unit
     */
    public function removeMeasuredUnit(string $measured_unit_id, array $options = []): \Recurly\Resources\MeasuredUnit
    {
        $path = $this->interpolatePath("/measured_units/{measured_unit_id}", ['measured_unit_id' => $measured_unit_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List a site's external products
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     *
     * @return \Recurly\Pager A list of the the external_products on a site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_external_products
     */
    public function listExternalProducts(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/external_products", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create an external product
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalProduct Returns the external product
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_external_product
     */
    public function createExternalProduct(array $body, array $options = []): \Recurly\Resources\ExternalProduct
    {
        $path = $this->interpolatePath("/external_products", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch an external product
     *
     * @param string $external_product_id External product id
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalProduct Settings for an external product.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_external_product
     */
    public function getExternalProduct(string $external_product_id, array $options = []): \Recurly\Resources\ExternalProduct
    {
        $path = $this->interpolatePath("/external_products/{external_product_id}", ['external_product_id' => $external_product_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an external product
     *
     * @param string $external_product_id External product id
     * @param array  $body                The body of the request.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalProduct Settings for an external product.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_external_product
     */
    public function updateExternalProduct(string $external_product_id, array $body, array $options = []): \Recurly\Resources\ExternalProduct
    {
        $path = $this->interpolatePath("/external_products/{external_product_id}", ['external_product_id' => $external_product_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Deactivate an external product
     *
     * @param string $external_product_id External product id
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalProduct Deactivated external product.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/deactivate_external_products
     */
    public function deactivateExternalProducts(string $external_product_id, array $options = []): \Recurly\Resources\ExternalProduct
    {
        $path = $this->interpolatePath("/external_products/{external_product_id}", ['external_product_id' => $external_product_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List the external product references for an external product
     *
     * @param string $external_product_id External product id
     * @param array  $options             Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     *
     * @return \Recurly\Pager A list of the the external product references for an external product.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_external_product_external_product_references
     */
    public function listExternalProductExternalProductReferences(string $external_product_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/external_products/{external_product_id}/external_product_references", ['external_product_id' => $external_product_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create an external product reference on an external product
     *
     * @param string $external_product_id External product id
     * @param array  $body                The body of the request.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalProductReferenceMini Details for the external product reference.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_external_product_external_product_reference
     */
    public function createExternalProductExternalProductReference(string $external_product_id, array $body, array $options = []): \Recurly\Resources\ExternalProductReferenceMini
    {
        $path = $this->interpolatePath("/external_products/{external_product_id}/external_product_references", ['external_product_id' => $external_product_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch an external product reference
     *
     * @param string $external_product_id           External product id
     * @param string $external_product_reference_id External product reference ID, e.g. `d39iun2fw1v4`.
     * @param array  $options                       Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalProductReferenceMini Details for an external product reference.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_external_product_external_product_reference
     */
    public function getExternalProductExternalProductReference(string $external_product_id, string $external_product_reference_id, array $options = []): \Recurly\Resources\ExternalProductReferenceMini
    {
        $path = $this->interpolatePath("/external_products/{external_product_id}/external_product_references/{external_product_reference_id}", ['external_product_id' => $external_product_id, 'external_product_reference_id' => $external_product_reference_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Deactivate an external product reference
     *
     * @param string $external_product_id           External product id
     * @param string $external_product_reference_id External product reference ID, e.g. `d39iun2fw1v4`.
     * @param array  $options                       Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalProductReferenceMini Details for an external product reference.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/deactivate_external_product_external_product_reference
     */
    public function deactivateExternalProductExternalProductReference(string $external_product_id, string $external_product_reference_id, array $options = []): \Recurly\Resources\ExternalProductReferenceMini
    {
        $path = $this->interpolatePath("/external_products/{external_product_id}/external_product_references/{external_product_reference_id}", ['external_product_id' => $external_product_id, 'external_product_reference_id' => $external_product_reference_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Create an external subscription
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalSubscription Returns the external subscription
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_external_subscription
     */
    public function createExternalSubscription(array $body, array $options = []): \Recurly\Resources\ExternalSubscription
    {
        $path = $this->interpolatePath("/external_subscriptions", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List the external subscriptions on a site
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     *
     * @return \Recurly\Pager A list of the the external_subscriptions on a site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_external_subscriptions
     */
    public function listExternalSubscriptions(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/external_subscriptions", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch an external subscription
     *
     * @param string $external_subscription_id External subscription ID, external_id or uuid. For ID no prefix is used e.g. `e28zov4fw0v2`. For external_id use prefix `external-id-`, e.g. `external-id-123456` and for uuid use prefix `uuid-` e.g. `uuid-7293239bae62777d8c1ae044a9843633`.
     * @param array  $options                  Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalSubscription Settings for an external subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_external_subscription
     */
    public function getExternalSubscription(string $external_subscription_id, array $options = []): \Recurly\Resources\ExternalSubscription
    {
        $path = $this->interpolatePath("/external_subscriptions/{external_subscription_id}", ['external_subscription_id' => $external_subscription_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an external subscription
     *
     * @param string $external_subscription_id External subscription id
     * @param array  $body                     The body of the request.
     * @param array  $options                  Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalSubscription Settings for an external subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/put_external_subscription
     */
    public function putExternalSubscription(string $external_subscription_id, array $body = [], array $options = []): \Recurly\Resources\ExternalSubscription
    {
        $path = $this->interpolatePath("/external_subscriptions/{external_subscription_id}", ['external_subscription_id' => $external_subscription_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * List the external invoices on an external subscription
     *
     * @param string $external_subscription_id External subscription id
     * @param array  $options                  Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     *
     * @return \Recurly\Pager A list of the the external_invoices on a site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_external_subscription_external_invoices
     */
    public function listExternalSubscriptionExternalInvoices(string $external_subscription_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/external_subscriptions/{external_subscription_id}/external_invoices", ['external_subscription_id' => $external_subscription_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create an external invoice
     *
     * @param string $external_subscription_id External subscription id
     * @param array  $body                     The body of the request.
     * @param array  $options                  Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalInvoice Returns the external invoice
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_external_invoice
     */
    public function createExternalInvoice(string $external_subscription_id, array $body, array $options = []): \Recurly\Resources\ExternalInvoice
    {
        $path = $this->interpolatePath("/external_subscriptions/{external_subscription_id}/external_invoices", ['external_subscription_id' => $external_subscription_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List a site's invoices
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['state'] (string): Invoice state.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['type'] (string): Filter by type when:
     *        - `type=charge`, only charge invoices will be returned.
     *        - `type=credit`, only credit invoices will be returned.
     *        - `type=non-legacy`, only charge and credit invoices will be returned.
     *        - `type=legacy`, only legacy invoices will be returned.
     *
     * @return \Recurly\Pager A list of the site's invoices.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_invoices
     */
    public function listInvoices(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/invoices", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch an invoice
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice An invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_invoice
     */
    public function getInvoice(string $invoice_id, array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an invoice
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice An invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_invoice
     */
    public function updateInvoice(string $invoice_id, array $body, array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Fetch an invoice as a PDF
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\BinaryFile An invoice as a PDF.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_invoice_pdf
     */
    public function getInvoicePdf(string $invoice_id, array $options = []): \Recurly\Resources\BinaryFile
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}.pdf", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Apply available credit to a pending or past due charge invoice
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice The updated invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/apply_credit_balance
     */
    public function applyCreditBalance(string $invoice_id, array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/apply_credit_balance", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Collect a pending or past due, automatic invoice
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice The updated invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/collect_invoice
     */
    public function collectInvoice(string $invoice_id, array $body = [], array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/collect", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Mark an open invoice as failed
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice The updated invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/mark_invoice_failed
     */
    public function markInvoiceFailed(string $invoice_id, array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/mark_failed", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Mark an open invoice as successful
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice The updated invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/mark_invoice_successful
     */
    public function markInvoiceSuccessful(string $invoice_id, array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/mark_successful", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Reopen a closed, manual invoice
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice The updated invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/reopen_invoice
     */
    public function reopenInvoice(string $invoice_id, array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/reopen", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Void a credit invoice.
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice The updated invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/void_invoice
     */
    public function voidInvoice(string $invoice_id, array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/void", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Record an external payment for a manual invoices.
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Transaction The recorded transaction.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/record_external_transaction
     */
    public function recordExternalTransaction(string $invoice_id, array $body, array $options = []): \Recurly\Resources\Transaction
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/transactions", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List an invoice's line items
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['original'] (string): Filter by original field.
     * - $options['params']['state'] (string): Filter by state field.
     * - $options['params']['type'] (string): Filter by type field.
     *
     * @return \Recurly\Pager A list of the invoice's line items.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_invoice_line_items
     */
    public function listInvoiceLineItems(string $invoice_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/line_items", ['invoice_id' => $invoice_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List the coupon redemptions applied to an invoice
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of the the coupon redemptions associated with the invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_invoice_coupon_redemptions
     */
    public function listInvoiceCouponRedemptions(string $invoice_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/coupon_redemptions", ['invoice_id' => $invoice_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List an invoice's related credit or charge invoices
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Pager A list of the credit or charge invoices associated with the invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_related_invoices
     */
    public function listRelatedInvoices(string $invoice_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/related_invoices", ['invoice_id' => $invoice_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Refund an invoice
     *
     * @param string $invoice_id Invoice ID or number. For ID no prefix is used e.g. `e28zov4fw0v2`. For number use prefix `number-`, e.g. `number-1000`. For number with prefix or country code, use `number-` and `prefix`, e.g. `number-TEST-FR1001`
     * @param array  $body       The body of the request.
     * @param array  $options    Associative array of optional parameters
     *
     * @return \Recurly\Resources\Invoice Returns the new credit invoice.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/refund_invoice
     */
    public function refundInvoice(string $invoice_id, array $body, array $options = []): \Recurly\Resources\Invoice
    {
        $path = $this->interpolatePath("/invoices/{invoice_id}/refund", ['invoice_id' => $invoice_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Create an invoice for revenue recovery
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns the new invoices.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_invoice_retry
     */
    public function createInvoiceRetry(array $body, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/invoices/recovery", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List a site's line items
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['original'] (string): Filter by original field.
     * - $options['params']['state'] (string): Filter by state field.
     * - $options['params']['type'] (string): Filter by type field.
     *
     * @return \Recurly\Pager A list of the site's line items.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_line_items
     */
    public function listLineItems(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/line_items", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch a line item
     *
     * @param string $line_item_id Line Item ID.
     * @param array  $options      Associative array of optional parameters
     *
     * @return \Recurly\Resources\LineItem A line item.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_line_item
     */
    public function getLineItem(string $line_item_id, array $options = []): \Recurly\Resources\LineItem
    {
        $path = $this->interpolatePath("/line_items/{line_item_id}", ['line_item_id' => $line_item_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Delete an uninvoiced line item
     *
     * @param string $line_item_id Line Item ID.
     * @param array  $options      Associative array of optional parameters
     *
     * @return \Recurly\EmptyResource Line item deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_line_item
     */
    public function removeLineItem(string $line_item_id, array $options = []): \Recurly\EmptyResource
    {
        $path = $this->interpolatePath("/line_items/{line_item_id}", ['line_item_id' => $line_item_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List a site's plans
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['state'] (string): Filter by state.
     *
     * @return \Recurly\Pager A list of plans.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_plans
     */
    public function listPlans(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/plans", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a plan
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Plan A plan.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_plan
     */
    public function createPlan(array $body, array $options = []): \Recurly\Resources\Plan
    {
        $path = $this->interpolatePath("/plans", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a plan
     *
     * @param string $plan_id Plan ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Plan A plan.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_plan
     */
    public function getPlan(string $plan_id, array $options = []): \Recurly\Resources\Plan
    {
        $path = $this->interpolatePath("/plans/{plan_id}", ['plan_id' => $plan_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update a plan
     *
     * @param string $plan_id Plan ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $body    The body of the request.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Plan A plan.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_plan
     */
    public function updatePlan(string $plan_id, array $body, array $options = []): \Recurly\Resources\Plan
    {
        $path = $this->interpolatePath("/plans/{plan_id}", ['plan_id' => $plan_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Remove a plan
     *
     * @param string $plan_id Plan ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Plan Plan deleted
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_plan
     */
    public function removePlan(string $plan_id, array $options = []): \Recurly\Resources\Plan
    {
        $path = $this->interpolatePath("/plans/{plan_id}", ['plan_id' => $plan_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List a plan's add-ons
     *
     * @param string $plan_id Plan ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['state'] (string): Filter by state.
     *
     * @return \Recurly\Pager A list of add-ons.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_plan_add_ons
     */
    public function listPlanAddOns(string $plan_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/plans/{plan_id}/add_ons", ['plan_id' => $plan_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create an add-on
     *
     * @param string $plan_id Plan ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $body    The body of the request.
     * @param array  $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\AddOn An add-on.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_plan_add_on
     */
    public function createPlanAddOn(string $plan_id, array $body, array $options = []): \Recurly\Resources\AddOn
    {
        $path = $this->interpolatePath("/plans/{plan_id}/add_ons", ['plan_id' => $plan_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a plan's add-on
     *
     * @param string $plan_id   Plan ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param string $add_on_id Add-on ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\AddOn An add-on.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_plan_add_on
     */
    public function getPlanAddOn(string $plan_id, string $add_on_id, array $options = []): \Recurly\Resources\AddOn
    {
        $path = $this->interpolatePath("/plans/{plan_id}/add_ons/{add_on_id}", ['plan_id' => $plan_id, 'add_on_id' => $add_on_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an add-on
     *
     * @param string $plan_id   Plan ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param string $add_on_id Add-on ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $body      The body of the request.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\AddOn An add-on.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_plan_add_on
     */
    public function updatePlanAddOn(string $plan_id, string $add_on_id, array $body, array $options = []): \Recurly\Resources\AddOn
    {
        $path = $this->interpolatePath("/plans/{plan_id}/add_ons/{add_on_id}", ['plan_id' => $plan_id, 'add_on_id' => $add_on_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Remove an add-on
     *
     * @param string $plan_id   Plan ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param string $add_on_id Add-on ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\AddOn Add-on deleted
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_plan_add_on
     */
    public function removePlanAddOn(string $plan_id, string $add_on_id, array $options = []): \Recurly\Resources\AddOn
    {
        $path = $this->interpolatePath("/plans/{plan_id}/add_ons/{add_on_id}", ['plan_id' => $plan_id, 'add_on_id' => $add_on_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List a site's price segments
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     *
     * @return \Recurly\Pager A list of price segments.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_price_segments
     */
    public function listPriceSegments(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/price_segments", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch a price segment
     *
     * @param string $price_segment_id The price segment ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $options          Associative array of optional parameters
     *
     * @return \Recurly\Resources\PriceSegment A price segment.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_price_segment
     */
    public function getPriceSegment(string $price_segment_id, array $options = []): \Recurly\Resources\PriceSegment
    {
        $path = $this->interpolatePath("/price_segments/{price_segment_id}", ['price_segment_id' => $price_segment_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List a site's add-ons
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['state'] (string): Filter by state.
     *
     * @return \Recurly\Pager A list of add-ons.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_add_ons
     */
    public function listAddOns(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/add_ons", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch an add-on
     *
     * @param string $add_on_id Add-on ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $options   Associative array of optional parameters
     *
     * @return \Recurly\Resources\AddOn An add-on.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_add_on
     */
    public function getAddOn(string $add_on_id, array $options = []): \Recurly\Resources\AddOn
    {
        $path = $this->interpolatePath("/add_ons/{add_on_id}", ['add_on_id' => $add_on_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List a site's shipping methods
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of the site's shipping methods.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_shipping_methods
     */
    public function listShippingMethods(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/shipping_methods", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a new shipping method
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\ShippingMethod A new shipping method.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_shipping_method
     */
    public function createShippingMethod(array $body, array $options = []): \Recurly\Resources\ShippingMethod
    {
        $path = $this->interpolatePath("/shipping_methods", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a shipping method
     *
     * @param string $shipping_method_id Shipping Method ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-usps_2-day`.
     * @param array  $options            Associative array of optional parameters
     *
     * @return \Recurly\Resources\ShippingMethod A shipping method.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_shipping_method
     */
    public function getShippingMethod(string $shipping_method_id, array $options = []): \Recurly\Resources\ShippingMethod
    {
        $path = $this->interpolatePath("/shipping_methods/{shipping_method_id}", ['shipping_method_id' => $shipping_method_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update an active Shipping Method
     *
     * @param string $shipping_method_id Shipping Method ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-usps_2-day`.
     * @param array  $body               The body of the request.
     * @param array  $options            Associative array of optional parameters
     *
     * @return \Recurly\Resources\ShippingMethod The updated shipping method.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_shipping_method
     */
    public function updateShippingMethod(string $shipping_method_id, array $body, array $options = []): \Recurly\Resources\ShippingMethod
    {
        $path = $this->interpolatePath("/shipping_methods/{shipping_method_id}", ['shipping_method_id' => $shipping_method_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Deactivate a shipping method
     *
     * @param string $shipping_method_id Shipping Method ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-usps_2-day`.
     * @param array  $options            Associative array of optional parameters
     *
     * @return \Recurly\Resources\ShippingMethod A shipping method.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/deactivate_shipping_method
     */
    public function deactivateShippingMethod(string $shipping_method_id, array $options = []): \Recurly\Resources\ShippingMethod
    {
        $path = $this->interpolatePath("/shipping_methods/{shipping_method_id}", ['shipping_method_id' => $shipping_method_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List a site's subscriptions
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['state'] (string): Filter by state.
     *        
     *        - When `state=active`, `state=canceled`, `state=expired`, or `state=future`, subscriptions with states that match the query and only those subscriptions will be returned.
     *        - When `state=in_trial`, only subscriptions that have a trial_started_at date earlier than now and a trial_ends_at date later than now will be returned.
     *        - When `state=live`, only subscriptions that are in an active, canceled, or future state or are in trial will be returned.
     *
     * @return \Recurly\Pager A list of the site's subscriptions.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_subscriptions
     */
    public function listSubscriptions(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/subscriptions", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a new subscription
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\Subscription A subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_subscription
     */
    public function createSubscription(array $body, array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Subscription A subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_subscription
     */
    public function getSubscription(string $subscription_id, array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update a subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Subscription A subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_subscription
     */
    public function updateSubscription(string $subscription_id, array $body, array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Terminate a subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['refund'] (string): The type of refund to perform:
     *        
     *        * `full` - Performs a full refund of the last invoice for the current subscription term.
     *        * `partial` - Prorates a refund based on the amount of time remaining in the current bill cycle.
     *        * `none` - Terminates the subscription without a refund.
     *        
     *        In the event that the most recent invoice is a $0 invoice paid entirely by credit, Recurly will apply the credit back to the customer’s account.
     *        
     *        You may also terminate a subscription with no refund and then manually refund specific invoices.
     * - $options['params']['charge'] (bool): Applicable only if the subscription has usage based add-ons and unbilled usage logged for the current billing cycle. If true, current billing cycle unbilled usage is billed on the final invoice. If false, Recurly will create a negative usage record for current billing cycle usage that will zero out the final invoice line items.
     *
     * @return \Recurly\Resources\Subscription An expired subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/terminate_subscription
     */
    public function terminateSubscription(string $subscription_id, array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Cancel a subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Subscription A canceled or failed subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/cancel_subscription
     */
    public function cancelSubscription(string $subscription_id, array $body = [], array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/cancel", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Reactivate a canceled subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Subscription An active subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/reactivate_subscription
     */
    public function reactivateSubscription(string $subscription_id, array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/reactivate", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Pause subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Subscription A subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/pause_subscription
     */
    public function pauseSubscription(string $subscription_id, array $body, array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/pause", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Resume subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Subscription A subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/resume_subscription
     */
    public function resumeSubscription(string $subscription_id, array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/resume", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Convert trial subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Subscription A subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/convert_trial
     */
    public function convertTrial(string $subscription_id, array $options = []): \Recurly\Resources\Subscription
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/convert_trial", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Fetch a preview of a subscription's renewal invoice(s)
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection A preview of the subscription's renewal invoice(s).
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_preview_renewal
     */
    public function getPreviewRenewal(string $subscription_id, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/preview_renewal", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Fetch a subscription's pending change
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\SubscriptionChange A subscription's pending change.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_subscription_change
     */
    public function getSubscriptionChange(string $subscription_id, array $options = []): \Recurly\Resources\SubscriptionChange
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/change", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Create a new subscription change
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\SubscriptionChange A subscription change.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_subscription_change
     */
    public function createSubscriptionChange(string $subscription_id, array $body, array $options = []): \Recurly\Resources\SubscriptionChange
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/change", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Delete the pending subscription change
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\EmptyResource Subscription change was deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_subscription_change
     */
    public function removeSubscriptionChange(string $subscription_id, array $options = []): \Recurly\EmptyResource
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/change", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Preview a new subscription change
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\SubscriptionChange A subscription change.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/preview_subscription_change
     */
    public function previewSubscriptionChange(string $subscription_id, array $body, array $options = []): \Recurly\Resources\SubscriptionChange
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/change/preview", ['subscription_id' => $subscription_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List a subscription's invoices
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['state'] (string): Invoice state.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['type'] (string): Filter by type when:
     *        - `type=charge`, only charge invoices will be returned.
     *        - `type=credit`, only credit invoices will be returned.
     *        - `type=non-legacy`, only charge and credit invoices will be returned.
     *        - `type=legacy`, only legacy invoices will be returned.
     *
     * @return \Recurly\Pager A list of the subscription's invoices.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_subscription_invoices
     */
    public function listSubscriptionInvoices(string $subscription_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/invoices", ['subscription_id' => $subscription_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List a subscription's line items
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['original'] (string): Filter by original field.
     * - $options['params']['state'] (string): Filter by state field.
     * - $options['params']['type'] (string): Filter by type field.
     *
     * @return \Recurly\Pager A list of the subscription's line items.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_subscription_line_items
     */
    public function listSubscriptionLineItems(string $subscription_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/line_items", ['subscription_id' => $subscription_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List the coupon redemptions for a subscription
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options         Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     *
     * @return \Recurly\Pager A list of the the coupon redemptions on a subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_subscription_coupon_redemptions
     */
    public function listSubscriptionCouponRedemptions(string $subscription_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/coupon_redemptions", ['subscription_id' => $subscription_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Show the coupon redemption for a subscription
     *
     * @param string $subscription_id      Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param string $coupon_redemption_id Coupon Redemption ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options              Associative array of optional parameters
     *
     * @return \Recurly\Resources\CouponRedemption The coupon redemption on a subscription.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_subscription_coupon_redemption
     */
    public function getSubscriptionCouponRedemption(string $subscription_id, string $coupon_redemption_id, array $options = []): \Recurly\Resources\CouponRedemption
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/coupon_redemptions/{coupon_redemption_id}", ['subscription_id' => $subscription_id, 'coupon_redemption_id' => $coupon_redemption_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Delete the coupon redemption from a subscription
     *
     * @param string $subscription_id      Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param string $coupon_redemption_id Coupon Redemption ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options              Associative array of optional parameters
     *
     * @return \Recurly\Resources\CouponRedemption Coupon redemption deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_subscription_coupon_redemption
     */
    public function removeSubscriptionCouponRedemption(string $subscription_id, string $coupon_redemption_id, array $options = []): \Recurly\Resources\CouponRedemption
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/coupon_redemptions/{coupon_redemption_id}", ['subscription_id' => $subscription_id, 'coupon_redemption_id' => $coupon_redemption_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List a subscription add-on's usage records
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param string $add_on_id       Add-on ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $options         Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `usage_timestamp` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=usage_timestamp` or `sort=recorded_timestamp`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=usage_timestamp` or `sort=recorded_timestamp`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['billing_status'] (string): Filter by usage record's billing status
     *
     * @return \Recurly\Pager A list of the subscription add-on's usage records.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_usage
     */
    public function listUsage(string $subscription_id, string $add_on_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/add_ons/{add_on_id}/usage", ['subscription_id' => $subscription_id, 'add_on_id' => $add_on_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Log a usage record on this subscription add-on
     *
     * @param string $subscription_id Subscription ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param string $add_on_id       Add-on ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-gold`.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\Usage The created usage record.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_usage
     */
    public function createUsage(string $subscription_id, string $add_on_id, array $body, array $options = []): \Recurly\Resources\Usage
    {
        $path = $this->interpolatePath("/subscriptions/{subscription_id}/add_ons/{add_on_id}/usage", ['subscription_id' => $subscription_id, 'add_on_id' => $add_on_id]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Get a usage record
     *
     * @param string $usage_id Usage Record ID.
     * @param array  $options  Associative array of optional parameters
     *
     * @return \Recurly\Resources\Usage The usage record.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_usage
     */
    public function getUsage(string $usage_id, array $options = []): \Recurly\Resources\Usage
    {
        $path = $this->interpolatePath("/usage/{usage_id}", ['usage_id' => $usage_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update a usage record
     *
     * @param string $usage_id Usage Record ID.
     * @param array  $body     The body of the request.
     * @param array  $options  Associative array of optional parameters
     *
     * @return \Recurly\Resources\Usage The updated usage record.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_usage
     */
    public function updateUsage(string $usage_id, array $body, array $options = []): \Recurly\Resources\Usage
    {
        $path = $this->interpolatePath("/usage/{usage_id}", ['usage_id' => $usage_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Delete a usage record.
     *
     * @param string $usage_id Usage Record ID.
     * @param array  $options  Associative array of optional parameters
     *
     * @return \Recurly\EmptyResource Usage was successfully deleted.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/remove_usage
     */
    public function removeUsage(string $usage_id, array $options = []): \Recurly\EmptyResource
    {
        $path = $this->interpolatePath("/usage/{usage_id}", ['usage_id' => $usage_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List a site's transactions
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['type'] (string): Filter by type field. The value `payment` will return both `purchase` and `capture` transactions.
     * - $options['params']['success'] (string): Filter by success field.
     *
     * @return \Recurly\Pager A list of the site's transactions.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_transactions
     */
    public function listTransactions(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/transactions", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch a transaction
     *
     * @param string $transaction_id Transaction ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options        Associative array of optional parameters
     *
     * @return \Recurly\Resources\Transaction A transaction.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_transaction
     */
    public function getTransaction(string $transaction_id, array $options = []): \Recurly\Resources\Transaction
    {
        $path = $this->interpolatePath("/transactions/{transaction_id}", ['transaction_id' => $transaction_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Fetch a unique coupon code
     *
     * @param string $unique_coupon_code_id Unique Coupon Code ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-abc-8dh2-def`.
     * @param array  $options               Associative array of optional parameters
     *
     * @return \Recurly\Resources\UniqueCouponCode A unique coupon code.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_unique_coupon_code
     */
    public function getUniqueCouponCode(string $unique_coupon_code_id, array $options = []): \Recurly\Resources\UniqueCouponCode
    {
        $path = $this->interpolatePath("/unique_coupon_codes/{unique_coupon_code_id}", ['unique_coupon_code_id' => $unique_coupon_code_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Deactivate a unique coupon code
     *
     * @param string $unique_coupon_code_id Unique Coupon Code ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-abc-8dh2-def`.
     * @param array  $options               Associative array of optional parameters
     *
     * @return \Recurly\Resources\UniqueCouponCode A unique coupon code.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/deactivate_unique_coupon_code
     */
    public function deactivateUniqueCouponCode(string $unique_coupon_code_id, array $options = []): \Recurly\Resources\UniqueCouponCode
    {
        $path = $this->interpolatePath("/unique_coupon_codes/{unique_coupon_code_id}", ['unique_coupon_code_id' => $unique_coupon_code_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * Restore a unique coupon code
     *
     * @param string $unique_coupon_code_id Unique Coupon Code ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-abc-8dh2-def`.
     * @param array  $options               Associative array of optional parameters
     *
     * @return \Recurly\Resources\UniqueCouponCode A unique coupon code.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/reactivate_unique_coupon_code
     */
    public function reactivateUniqueCouponCode(string $unique_coupon_code_id, array $options = []): \Recurly\Resources\UniqueCouponCode
    {
        $path = $this->interpolatePath("/unique_coupon_codes/{unique_coupon_code_id}/restore", ['unique_coupon_code_id' => $unique_coupon_code_id]);
        return $this->makeRequest('PUT', $path, [], $options);
    }
  
    /**
     * Create a new purchase
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns the new invoices
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_purchase
     */
    public function createPurchase(array $body, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/purchases", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Preview a new purchase
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns preview of the new invoices
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/preview_purchase
     */
    public function previewPurchase(array $body, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/purchases/preview", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Create a pending purchase
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns the pending invoice
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_pending_purchase
     */
    public function createPendingPurchase(array $body, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/purchases/pending", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Authorize a purchase
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns the authorize invoice
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_authorize_purchase
     */
    public function createAuthorizePurchase(array $body, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/purchases/authorize", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Capture a purchase
     *
     * @param string $transaction_id Transaction ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options        Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns the captured invoice
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_capture_purchase
     */
    public function createCapturePurchase(string $transaction_id, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/purchases/{transaction_id}/capture", ['transaction_id' => $transaction_id]);
        return $this->makeRequest('POST', $path, [], $options);
    }
  
    /**
     * Cancel Purchase
     *
     * @param string $transaction_id Transaction ID or UUID. For ID no prefix is used e.g. `e28zov4fw0v2`. For UUID use prefix `uuid-`, e.g. `uuid-123457890`.
     * @param array  $options        Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceCollection Returns the cancelled invoice
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/cancelPurchase
     */
    public function cancelpurchase(string $transaction_id, array $options = []): \Recurly\Resources\InvoiceCollection
    {
        $path = $this->interpolatePath("/purchases/{transaction_id}/cancel/", ['transaction_id' => $transaction_id]);
        return $this->makeRequest('POST', $path, [], $options);
    }
  
    /**
     * List the dates that have an available export to download.
     *
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExportDates Returns a list of dates.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_export_dates
     */
    public function getExportDates(array $options = []): \Recurly\Resources\ExportDates
    {
        $path = $this->interpolatePath("/export_dates", []);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List of the export files that are available to download.
     *
     * @param string $export_date Date for which to get a list of available automated export files. Date must be in YYYY-MM-DD format.
     * @param array  $options     Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExportFiles Returns a list of export files to download.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_export_files
     */
    public function getExportFiles(string $export_date, array $options = []): \Recurly\Resources\ExportFiles
    {
        $path = $this->interpolatePath("/export_dates/{export_date}/export_files", ['export_date' => $export_date]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List the dunning campaigns for a site
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     *
     * @return \Recurly\Pager A list of the the dunning_campaigns on an account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_dunning_campaigns
     */
    public function listDunningCampaigns(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/dunning_campaigns", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create a new dunning campaign
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\DunningCampaign A new dunning campaign.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_dunning_campaign
     */
    public function createDunningCampaign(array $body, array $options = []): \Recurly\Resources\DunningCampaign
    {
        $path = $this->interpolatePath("/dunning_campaigns", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a dunning campaign
     *
     * @param string $dunning_campaign_id Dunning Campaign ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\DunningCampaign Settings for a dunning campaign.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_dunning_campaign
     */
    public function getDunningCampaign(string $dunning_campaign_id, array $options = []): \Recurly\Resources\DunningCampaign
    {
        $path = $this->interpolatePath("/dunning_campaigns/{dunning_campaign_id}", ['dunning_campaign_id' => $dunning_campaign_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Update a dunning campaign
     *
     * @param string $dunning_campaign_id Dunning Campaign ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body                The body of the request.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\DunningCampaign The updated dunning campaign.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/update_dunning_campaign
     */
    public function updateDunningCampaign(string $dunning_campaign_id, array $body, array $options = []): \Recurly\Resources\DunningCampaign
    {
        $path = $this->interpolatePath("/dunning_campaigns/{dunning_campaign_id}", ['dunning_campaign_id' => $dunning_campaign_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Deactivate a dunning campaign
     *
     * @param string $dunning_campaign_id Dunning Campaign ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\DunningCampaign The deactivated dunning campaign.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/deactivate_dunning_campaign
     */
    public function deactivateDunningCampaign(string $dunning_campaign_id, array $options = []): \Recurly\Resources\DunningCampaign
    {
        $path = $this->interpolatePath("/dunning_campaigns/{dunning_campaign_id}", ['dunning_campaign_id' => $dunning_campaign_id]);
        return $this->makeRequest('DELETE', $path, [], $options);
    }
  
    /**
     * List the custom email templates assignable to a dunning campaign interval
     *
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Pager A list of the site's assignable custom email templates.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_dunning_campaign_email_templates
     */
    public function listDunningCampaignEmailTemplates(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/dunning_campaigns/email_templates", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Assign a dunning campaign to multiple plans
     *
     * @param string $dunning_campaign_id Dunning Campaign ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $body                The body of the request.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\DunningCampaignsBulkUpdateResponse A list of updated plans.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/put_dunning_campaign_bulk_update
     */
    public function putDunningCampaignBulkUpdate(string $dunning_campaign_id, array $body, array $options = []): \Recurly\Resources\DunningCampaignsBulkUpdateResponse
    {
        $path = $this->interpolatePath("/dunning_campaigns/{dunning_campaign_id}/bulk_update", ['dunning_campaign_id' => $dunning_campaign_id]);
        return $this->makeRequest('PUT', $path, $body, $options);
    }
  
    /**
     * Show the invoice templates for a site
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     *
     * @return \Recurly\Pager A list of the the invoice templates on a site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_invoice_templates
     */
    public function listInvoiceTemplates(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/invoice_templates", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch an invoice template
     *
     * @param string $invoice_template_id Invoice template ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\InvoiceTemplate Settings for an invoice template.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_invoice_template
     */
    public function getInvoiceTemplate(string $invoice_template_id, array $options = []): \Recurly\Resources\InvoiceTemplate
    {
        $path = $this->interpolatePath("/invoice_templates/{invoice_template_id}", ['invoice_template_id' => $invoice_template_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List the external invoices on a site
     *
     * @param array $options Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     *
     * @return \Recurly\Pager A list of the the external_invoices on a site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_external_invoices
     */
    public function listExternalInvoices(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/external_invoices", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch an external invoice
     *
     * @param string $external_invoice_id External invoice ID, e.g. `e28zov4fw0v2`.
     * @param array  $options             Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalInvoice Returns the external invoice
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/show_external_invoice
     */
    public function showExternalInvoice(string $external_invoice_id, array $options = []): \Recurly\Resources\ExternalInvoice
    {
        $path = $this->interpolatePath("/external_invoices/{external_invoice_id}", ['external_invoice_id' => $external_invoice_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List the external payment phases on an external subscription
     *
     * @param string $external_subscription_id External subscription id
     * @param array  $options                  Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     *
     * @return \Recurly\Pager A list of the the external_payment_phases on a site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_external_subscription_external_payment_phases
     */
    public function listExternalSubscriptionExternalPaymentPhases(string $external_subscription_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/external_subscriptions/{external_subscription_id}/external_payment_phases", ['external_subscription_id' => $external_subscription_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch an external payment phase
     *
     * @param string $external_subscription_id  External subscription id
     * @param string $external_payment_phase_id External payment phase ID, e.g. `a34ypb2ef9w1`.
     * @param array  $options                   Associative array of optional parameters
     *
     * @return \Recurly\Resources\ExternalPaymentPhase Details for an external payment phase.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_external_subscription_external_payment_phase
     */
    public function getExternalSubscriptionExternalPaymentPhase(string $external_subscription_id, string $external_payment_phase_id, array $options = []): \Recurly\Resources\ExternalPaymentPhase
    {
        $path = $this->interpolatePath("/external_subscriptions/{external_subscription_id}/external_payment_phases/{external_payment_phase_id}", ['external_subscription_id' => $external_subscription_id, 'external_payment_phase_id' => $external_payment_phase_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List entitlements granted to an account
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['state'] (string): Filter the entitlements based on the state of the applicable subscription.
     *        
     *        - When `state=active`, `state=canceled`, `state=expired`, or `state=future`, subscriptions with states that match the query and only those subscriptions will be returned.
     *        - When no state is provided, subscriptions with active or canceled states will be returned.
     *
     * @return \Recurly\Pager A list of the entitlements granted to an account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_entitlements
     */
    public function listEntitlements(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/entitlements", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List an account's external subscriptions
     *
     * @param string $account_id Account ID or code. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-bob`.
     * @param array  $options    Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     *
     * @return \Recurly\Pager A list of the the external_subscriptions on an account.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_account_external_subscriptions
     */
    public function listAccountExternalSubscriptions(string $account_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/accounts/{account_id}/external_subscriptions", ['account_id' => $account_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Fetch a business entity
     *
     * @param string $business_entity_id Business Entity ID. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-entity1`.
     * @param array  $options            Associative array of optional parameters
     *
     * @return \Recurly\Resources\BusinessEntity Business entity details
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_business_entity
     */
    public function getBusinessEntity(string $business_entity_id, array $options = []): \Recurly\Resources\BusinessEntity
    {
        $path = $this->interpolatePath("/business_entities/{business_entity_id}", ['business_entity_id' => $business_entity_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * List business entities
     *
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Pager List of all business entities on your site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_business_entities
     */
    public function listBusinessEntities(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/business_entities", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * List gift cards
     *
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Pager List of all created gift cards on your site.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_gift_cards
     */
    public function listGiftCards(array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/gift_cards", []);
        return new \Recurly\Pager($this, $path, $options);
    }
  
    /**
     * Create gift card
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\GiftCard Returns the gift card
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/create_gift_card
     */
    public function createGiftCard(array $body, array $options = []): \Recurly\Resources\GiftCard
    {
        $path = $this->interpolatePath("/gift_cards", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Fetch a gift card
     *
     * @param string $gift_card_id Gift Card ID, e.g. `e28zov4fw0v2`.
     * @param array  $options      Associative array of optional parameters
     *
     * @return \Recurly\Resources\GiftCard Gift card details
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/get_gift_card
     */
    public function getGiftCard(string $gift_card_id, array $options = []): \Recurly\Resources\GiftCard
    {
        $path = $this->interpolatePath("/gift_cards/{gift_card_id}", ['gift_card_id' => $gift_card_id]);
        return $this->makeRequest('GET', $path, [], $options);
    }
  
    /**
     * Preview gift card
     *
     * @param array $body    The body of the request.
     * @param array $options Associative array of optional parameters
     *
     * @return \Recurly\Resources\GiftCard Returns the gift card
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/preview_gift_card
     */
    public function previewGiftCard(array $body, array $options = []): \Recurly\Resources\GiftCard
    {
        $path = $this->interpolatePath("/gift_cards/preview", []);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * Redeem gift card
     *
     * @param string $redemption_code Gift Card redemption code, e.g., `N1A2T8IRXSCMO40V`.
     * @param array  $body            The body of the request.
     * @param array  $options         Associative array of optional parameters
     *
     * @return \Recurly\Resources\GiftCard Redeems and returns the gift card
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/redeem_gift_card
     */
    public function redeemGiftCard(string $redemption_code, array $body, array $options = []): \Recurly\Resources\GiftCard
    {
        $path = $this->interpolatePath("/gift_cards/{redemption_code}/redeem", ['redemption_code' => $redemption_code]);
        return $this->makeRequest('POST', $path, $body, $options);
    }
  
    /**
     * List a business entity's invoices
     *
     * @param string $business_entity_id Business Entity ID. For ID no prefix is used e.g. `e28zov4fw0v2`. For code use prefix `code-`, e.g. `code-entity1`.
     * @param array  $options            Associative array of optional parameters
     *
     * Supported optional query string parameters:
     *
     * - $options['params']['ids'] (array): Filter results by their IDs. Up to 200 IDs can be passed at once using
     *        commas as separators, e.g. `ids=h1at4d57xlmy,gyqgg0d3v9n1,jrsm5b4yefg6`.
     *        
     *        **Important notes:**
     *        
     *        * The `ids` parameter cannot be used with any other ordering or filtering
     *          parameters (`limit`, `order`, `sort`, `begin_time`, `end_time`, etc)
     *        * Invalid or unknown IDs will be ignored, so you should check that the
     *          results correspond to your request.
     *        * Records are returned in an arbitrary order. Since results are all
     *          returned at once you can sort the records yourself.
     * - $options['params']['state'] (string): Invoice state.
     * - $options['params']['limit'] (int): Limit number of records 1-200.
     * - $options['params']['order'] (string): Sort order.
     * - $options['params']['sort'] (string): Sort field. You *really* only want to sort by `updated_at` in ascending
     *        order. In descending order updated records will move behind the cursor and could
     *        prevent some records from being returned.
     * - $options['params']['begin_time'] (string): Inclusively filter by begin_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['end_time'] (string): Inclusively filter by end_time when `sort=created_at` or `sort=updated_at`.
     *        **Note:** this value is an ISO8601 timestamp. A partial timestamp that does not include a time zone will default to UTC.
     * - $options['params']['type'] (string): Filter by type when:
     *        - `type=charge`, only charge invoices will be returned.
     *        - `type=credit`, only credit invoices will be returned.
     *        - `type=non-legacy`, only charge and credit invoices will be returned.
     *        - `type=legacy`, only legacy invoices will be returned.
     *
     * @return \Recurly\Pager A list of the business entity's invoices.
     * @link   https://developers.recurly.com/api/v2021-02-25#operation/list_business_entity_invoices
     */
    public function listBusinessEntityInvoices(string $business_entity_id, array $options = []): \Recurly\Pager
    {
        $path = $this->interpolatePath("/business_entities/{business_entity_id}/invoices", ['business_entity_id' => $business_entity_id]);
        return new \Recurly\Pager($this, $path, $options);
    }
  
}