import CandleRepository from '../Repository/CandleRepository.js';
import ChartSegmentRepository from '../Repository/ChartSegmentRepository.js';
import ChartZoneRepository from '../Repository/ChartZoneRepository.js';
import MarketRepository from '../Repository/MarketRepository.js';
import TimeSeriesPointRepository from '../Repository/TimeSeriesPointRepository.js';
import TradeMarkerRepository from '../Repository/TradeMarkerRepository.js';

const generatedRepositories = [CandleRepository, ChartSegmentRepository, ChartZoneRepository, MarketRepository, TimeSeriesPointRepository, TradeMarkerRepository];

export default generatedRepositories;
