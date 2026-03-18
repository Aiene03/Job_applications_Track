const JSEARCH_API_KEY = '4f094edfa4msh5707929af3502e8p13ed40jsnb4627bcba70d';
const JSEARCH_API_HOST = 'jsearch.p.rapidapi.com';
const BASE_URL = 'https://jsearch.p.rapidapi.com';

export const searchJobs = async (query, location = '', page = 1) => {
  try {
    const fullQuery = location ? `${query} in ${location}` : query;
    const url = `${BASE_URL}/search?query=${encodeURIComponent(fullQuery)}&page=${page}`;
    
    const response = await fetch(url, {
      method: 'GET',
      headers: {
        'X-RapidAPI-Key': JSEARCH_API_KEY,
        'X-RapidAPI-Host': JSEARCH_API_HOST,
      },
    });

    const data = await response.json();
    return data.data || [];
  } catch (error) {
    console.error('Job search failed:', error);
    throw error;
  }
};
