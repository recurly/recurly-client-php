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
class CouponRedemptionMini extends RecurlyResource
{
    private $_coupon;
    private $_created_at;
    private $_discount_period_ends_at;
    private $_discounted;
    private $_id;
    private $_object;
    private $_remaining_discount;
    private $_remaining_duration;
    private $_state;

    protected static $array_hints = [
    ];

    
    /**
    * Getter method for the coupon attribute.
    * 
    *
    * @return ?\Recurly\Resources\CouponMini
    */
    public function getCoupon(): ?\Recurly\Resources\CouponMini
    {
        return $this->_coupon;
    }

    /**
    * Setter method for the coupon attribute.
    *
    * @param \Recurly\Resources\CouponMini $coupon
    *
    * @return void
    */
    public function setCoupon(\Recurly\Resources\CouponMini $coupon): void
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
}