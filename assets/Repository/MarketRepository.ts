import AbstractApiRepository from '@wexample/js-api-entity/Common/AbstractApiRepository';
import Market from '../Entity/Market.js';

export default class MarketRepository extends AbstractApiRepository<Market> {
  static getEntityType() {
    return Market;
  }
}
