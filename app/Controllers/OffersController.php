<?php

class OffersController
{
    private $offerRepository;

    public function __construct($offerRepository)
    {
        $this->offerRepository = $offerRepository;
    }

    public function index()
    {
        $offers = $this->offerRepository->getAllActiveOffers();

        $prepared = [];
        foreach ($offers as $offer) {
            $requirements = [];

            if ($offer->getRequiredUserType()) {
                $requirements[] = ucfirst($offer->getRequiredUserType()) . " profile";
            }

            if ($offer->getMinPoints() !== null && $offer->getMinPoints() > 0) {
                $requirements[] = $offer->getMinPoints() . " loyalty points";
            }

            if ($offer->getReqMember()) {
                $requirements[] = "Membership required";
            }

            if ($offer->getMinPeople() !== null) {
                $requirements[] = "Minimum " . $offer->getMinPeople() . " people";
            }

            switch ($offer->getDiscountType()) {
                case 'percent':
                    $discountLabel = $offer->getDiscountValue() . "% off";
                    break;
                case 'fixed':
                    $discountLabel = number_format((float) $offer->getDiscountValue(), 2) . " kr. off";
                    break;
                case 'gift':
                    $discountLabel = "Free gift";
                    break;
                default:
                    $discountLabel = "Special offer";
                    break;
            }

            $prepared[] = new OfferListItem(
                $offer,
                $requirements,
                empty($requirements),
                $discountLabel
            );
        }

        return [
            'offers' => $prepared
        ];
    }
}
