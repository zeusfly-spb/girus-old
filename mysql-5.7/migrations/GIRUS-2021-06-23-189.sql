update
    offer
    , service
set
    offer.price=json_extract(offer.prices, '$[0][0]') * 1
  , offer.price_partner=json_extract(offer.prices_partner, '$[0][0]') * 1
  , service.price=json_extract(offer.prices, '$[0][0]') * 1
  , service.price_partner=json_extract(offer.prices_partner, '$[0][0]') * 1
where
      offer.service=service.id
  and service.type='excursion'
;