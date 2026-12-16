import AbstractApiRepository from '@wexample/js-api-entity/Common/AbstractApiRepository';
import ChartSegment from '../Entity/ChartSegment.js';

export default class ChartSegmentRepository extends AbstractApiRepository<ChartSegment> {
  static getEntityType() {
    return ChartSegment;
  }
}
