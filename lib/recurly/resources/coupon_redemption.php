<?php
/**
 * This file is automatically created by Recurly's OpenAPI generation process
 * and thus any edits you make by hand will be lost. If you wish to make a
 * change to this file, please create a Github issue explaining the changes you
 * need and we will usher them to the appropriate places.
 */
namespace Recurly\Resources;

use Recurly\RecurlyResource;

// phpcs:disable
class CouponRedemption extends RecurlyResource
{
    private $_account;
    private $_coupon;
    private $_created_at;
    private $_currency;
    private $_discount_period_ends_at;
    private $_discounted;
    private $_id;
    private $_object;
    private $_remaining_discount;
    private $_remaining_duration;
    private $_removed_at;
    private $_state;
    private $_subscription_id;
    private $_updated_at;
    private $_uuid;

    protected static $array_hints = [
    ];

    
    /**
    * Getter method for the account attribute.
    * The Account on which the coupon was applied.
    *
    * @return ?\Recurly\Resources\AccountMini
    */
    public function getAccount(): ?\Recurly\Resources\AccountMini
    {
        return $this->_account;
    }

    /**
    * Setter method for the account attribute.
    *
    * @param \Recurly\Resources\AccountMini $account
    *
    * @return void
    */
    public function setAccount(\Recurly\Resources\AccountMini $account): void
    {
        $this->_account = $account;
    }

    /**
    * Getter method for the coupon attribute.
    * 
    *
    * @return ?\Recurly\Resources\Coupon
    */
    public function getCoupon(): ?\Recurly\Resources\Coupon
    {
        return $this->_coupon;
    }

    /**
    * Setter method for the coupon attribute.
    *
    * @param \Recurly\Resources\Coupon $coupon
    *
    * @return void
    */
    public function setCoupon(\Recurly\Resources\Coupon $coupon): void
    {
        $this->_coupon = $coupon;
    }

    /**
    * Getter method for the created_at attribute.
    * Created at
    *
    * @return ?string
    */
    public function getCreatedAt(): ?string
    {
        return $this->_created_at;
    }

    /**
    * Setter method for the created_at attribute.
    *
    * @param string $created_at
    *
    * @return void
    */
    public function setCreatedAt(string $created_at): void
    {
        $this->_created_at = $created_at;
    }

    /**
    * Getter method for the currency attribute.
    * 3-letter ISO 4217 currency code.
    *
    * @return ?string
    */
    public function getCurrency(): ?string
    {
        return $this->_currency;
    }

    /**
    * Setter method for the currency attribute.
    *
    * @param string $currency
    *
    * @return void
    */
    public function setCurrency(string $currency): void
    {
        $this->_currency = $currency;
    }

    /**
    * Getter method for the discount_period_ends_at attribute.
    * The end of the current discount period for a draw_down application mode coupon with a time-limited duration. Null when the coupon does not use the draw_down application mode with a time-limited duration.
    *
    * @return ?string
    */
    public function getDiscountPeriodEndsAt(): ?string
    {
        return $this->_discount_period_ends_at;
    }

    /**
    * Setter method for the discount_period_ends_at attribute.
    *
    * @param string $discount_period_ends_at
    *
    * @return void
    */
    public function setDiscountPeriodEndsAt(string $discount_period_ends_at): void
    {
        $this->_discount_period_ends_at = $discount_period_ends_at;
    }

    /**
    * Getter method for the discounted attribute.
    * The amount that was discounted upon the application of the coupon, formatted with the currency.
    *
    * @return ?float
    */
    public function getDiscounted(): ?float
    {
        return $this->_discounted;
    }

    /**
    * Setter method for the discounted attribute.
    *
    * @param float $discounted
    *
    * @return void
    */
    public function setDiscounted(float $discounted): void
    {
        $this->_discounted = $discounted;
    }

    /**
    * Getter method for the id attribute.
    * Coupon Redemption ID
    *
    * @return ?string
    */
    public function getId(): ?string
    {
        return $this->_id;
    }

    /**
    * Setter method for the id attribute.
    *
    * @param string $id
    *
    * @return void
    */
    public function setId(string $id): void
    {
        $this->_id = $id;
    }

    /**
    * Getter method for the object attribute.
    * Will always be `coupon`.
    *
    * @return ?string
    */
    public function getObject(): ?string
    {
        return $this->_object;
    }

    /**
    * Setter method for the object attribute.
    *
    * @param string $object
    *
    * @return void
    */
    public function setObject(string $object): void
    {
        $this->_object = $object;
    }

    /**
    * Getter method for the remaining_discount attribute.
    * The remaining discount budget of a draw_down application mode coupon, formatted with the currency. Null when the coupon does not use the draw_down application mode or its budget resets each billing period.
    *
    * @return ?float
    */
    public function getRemainingDiscount(): ?float
    {
        return $this->_remaining_discount;
    }

    /**
    * Setter method for the remaining_discount attribute.
    *
    * @param float $remaining_discount
    *
    * @return void
    */
    public function setRemainingDiscount(float $remaining_discount): void
    {
        $this->_remaining_discount = $remaining_discount;
    }

    /**
    * Getter method for the remaining_duration attribute.
    * 
    *
    * @return ?\Recurly\Resources\CouponRedemptionRemainingDuration
    */
    public function getRemainingDuration(): ?\Recurly\Resources\CouponRedemptionRemainingDuration
    {
        return $this->_remaining_duration;
    }

    /**
    * Setter method for the remaining_duration attribute.
    *
    * @param \Recurly\Resources\CouponRedemptionRemainingDuration $remaining_duration
    *
    * @return void
    */
    public function setRemainingDuration(\Recurly\Resources\CouponRedemptionRemainingDuration $remaining_duration): void
    {
        $this->_remaining_duration = $remaining_duration;
    }

    /**
    * Getter method for the removed_at attribute.
    * The date and time the redemption was removed from the account (un-redeemed).
    *
    * @return ?string
    */
    public function getRemovedAt(): ?string
    {
        return $this->_removed_at;
    }

    /**
    * Setter method for the removed_at attribute.
    *
    * @param string $removed_at
    *
    * @return void
    */
    public function setRemovedAt(string $removed_at): void
    {
        $this->_removed_at = $removed_at;
    }

    /**
    * Getter method for the state attribute.
    * Coupon Redemption state
    *
    * @return ?string
    */
    public function getState(): ?string
    {
        return $this->_state;
    }

    /**
    * Setter method for the state attribute.
    *
    * @param string $state
    *
    * @return void
    */
    public function setState(string $state): void
    {
        $this->_state = $state;
    }

    /**
    * Getter method for the subscription_id attribute.
    * Subscription ID
    *
    * @return ?string
    */
    public function getSubscriptionId(): ?string
    {
        return $this->_subscription_id;
    }

    /**
    * Setter method for the subscription_id attribute.
    *
    * @param string $subscription_id
    *
    * @return void
    */
    public function setSubscriptionId(string $subscription_id): void
    {
        $this->_subscription_id = $subscription_id;
    }

    /**
    * Getter method for the updated_at attribute.
    * Last updated at
    *
    * @return ?string
    */
    public function getUpdatedAt(): ?string
    {
        return $this->_updated_at;
    }

    /**
    * Setter method for the updated_at attribute.
    *
    * @param string $updated_at
    *
    * @return void
    */
    public function setUpdatedAt(string $updated_at): void
    {
        $this->_updated_at = $updated_at;
    }

    /**
    * Getter method for the uuid attribute.
    * The UUID is useful for matching data with the CSV exports and building URLs into Recurly's UI.
    *
    * @return ?string
    */
    public function getUuid(): ?string
    {
        return $this->_uuid;
    }

    /**
    * Setter method for the uuid attribute.
    *
    * @param string $uuid
    *
    * @return void
    */
    public function setUuid(string $uuid): void
    {
        $this->_uuid = $uuid;
    }
}