import AbstractApiRepository from '@wexample/js-api-entity/Common/AbstractApiRepository';
import ChartZone from '../Entity/ChartZone.js';

export default class ChartZoneRepository extends AbstractApiRepository<ChartZone> {
  static getEntityType() {
    return ChartZone;
  }
}
