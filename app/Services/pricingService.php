<?php

class PricingService
{
    private $userRepository;
    private $offerRepository;

    public function __construct($userRepository, $offerRepository)
    {
        $this->userRepository = $userRepository;
        $this->offerRepository = $offerRepository;
    }


    public function calculateShowingPrice($basePrice, $people, $userId = null, $offerId = null)
    {
        $basePrice = (float) $basePrice;
        $people = max(1, (int) $people);

        $groupTotal = $basePrice * $people;
        $memberDiscount = 0;
        $groupDiscount = 0;
        $offerDiscount = 0;
        $offerApplied = false;

        $groupDiscountAmount = 0;
        $memberDiscountAmount = 0;
        $offerDiscountAmount = 0;

        // Group discount
        if ($people >= 4) {
            $groupDiscount = 0.20;
        } elseif ($people >= 3) {
            $groupDiscount = 0.15;
        }

        $originalTotal = $groupTotal;
        $groupTotal *= (1 - $groupDiscount);
        $groupDiscountAmount = $originalTotal - $groupTotal;

        // Fetch user information if logged in
        $user = null;

        if ($userId !== null) {
            $user = $this->userRepository->getUserPricingInfo($userId);

            // Membership discount
            if ($user && $user->getIsMember()) {
                $memberDiscount = 0.05;
                $originalTotal = $groupTotal;
                $groupTotal *= (1 - $memberDiscount);
                $memberDiscountAmount = $originalTotal - $groupTotal;
            }
        }

        // Selected offer
        if ($user && $offerId !== null) {
            $offer = $this->offerRepository->getAvailableOfferForUser($offerId, $userId);

            if ($offer) {
                $eligible = true;

                if (
                    $offer->getMinPeople() !== null &&
                    $people < $offer->getMinPeople()
                ) {
                    $eligible = false;
                }

                if (
                    $offer->getRequiredUserType() !== null &&
                    $user->getUserType() !== $offer->getRequiredUserType()
                ) {
                    $eligible = false;
                }

                if (
                    $offer->getMinPoints() !== null &&
                    $user->getPoints() < $offer->getMinPoints()
                ) {
                    $eligible = false;
                }

                if ($offer->getReqMember() && !$user->getIsMember()) {
                    $eligible = false;
                }

                if ($eligible) {
                    $offerApplied = true;
                    $originalTotal = $groupTotal;

                    if ($offer->getDiscountType() === 'percent') {
                        $offerDiscount = (float) $offer->getDiscountValue() / 100;
                        $groupTotal *= (1 - $offerDiscount);
                    } elseif ($offer->getDiscountType() === 'fixed') {
                        $offerDiscount = (float) $offer->getDiscountValue();
                        $groupTotal -= $offerDiscount;
                    }

                    $groupTotal = max(0, $groupTotal);
                    $offerDiscountAmount = $originalTotal - $groupTotal;
                }
            }
        }

        // Final price calculations
        $groupTotal = max(0, round($groupTotal, 2));
        $pricePerPerson = round($groupTotal / $people, 2);

        // Create PlanPriceLine models
        $priceLines = [
            new PlanPriceLine(
                description: 'Cinema ticket',
                unitPrice: $basePrice,
                sortOrder: 0
            )
        ];

        if ($groupDiscountAmount > 0) {
            $priceLines[] = new PlanPriceLine(
                description: 'Group discount (' . $people . ' people)',
                unitPrice: -round($groupDiscountAmount / $people, 2),
                sortOrder: count($priceLines)
            );
        }

        if ($memberDiscountAmount > 0) {
            $priceLines[] = new PlanPriceLine(
                description: 'Membership discount',
                unitPrice: -round($memberDiscountAmount / $people, 2),
                sortOrder: count($priceLines)
            );
        }

        if ($offerDiscountAmount > 0) {
            $priceLines[] = new PlanPriceLine(
                description: 'Offer discount',
                unitPrice: -round($offerDiscountAmount / $people, 2),
                sortOrder: count($priceLines)
            );
        }

        // Correct any rounding difference
        $lineTotal = array_sum(
            array_map(
                fn($line) => $line->getUnitPrice(),
                $priceLines
            )
        );

        $roundingDifference = round($pricePerPerson - $lineTotal, 2);

        if ($roundingDifference != 0) {
            $priceLines[] = new PlanPriceLine(
                description: 'Price adjustment',
                unitPrice: $roundingDifference,
                sortOrder: count($priceLines)
            );
        }

        return [
            'base_price' => $basePrice,
            'group_discount' => $groupDiscount,
            'member_discount' => $memberDiscount,
            'offer_applied' => $offerApplied,
            'offer_discount' => $offerDiscount,
            'group_discount_amount' => $groupDiscountAmount,
            'member_discount_amount' => $memberDiscountAmount,
            'offer_discount_amount' => $offerDiscountAmount,
            'total_price' => $groupTotal,
            'price_per_person' => $pricePerPerson,
            'price_lines' => $priceLines
        ];
    }
}
