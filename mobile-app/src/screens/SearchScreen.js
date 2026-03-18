import React, { useState } from 'react';
import { View, Text, TextInput, TouchableOpacity, FlatList, StyleSheet, ActivityIndicator, Alert } from 'react-native';
import { searchJobs } from '../services/jsearchApi';
import { db, auth } from '../config/firebase';
import { collection, addDoc, serverTimestamp } from 'firebase/firestore';
import { Search, MapPin, Briefcase, Plus } from 'lucide-react-native';

export default function SearchScreen() {
  const [query, setQuery] = useState('');
  const [location, setLocation] = useState('');
  const [jobs, setJobs] = useState([]);
  const [loading, setLoading] = useState(false);

  const handleSearch = async () => {
    if (!query) return;
    setLoading(true);
    try {
      const results = await searchJobs(query, location);
      setJobs(results);
    } catch (error) {
      Alert.alert('Error', 'Failed to fetch jobs. Please try again.');
    } finally {
      setLoading(false);
    }
  };

  const saveJob = async (job) => {
    try {
      await addDoc(collection(db, 'applications'), {
        userId: auth.currentUser.uid,
        company: job.employer_name || 'Unknown',
        position: job.job_title || 'Unknown',
        status: 'Applied',
        appliedDate: serverTimestamp(),
        location: job.job_city ? `${job.job_city}, ${job.job_state}` : 'Remote',
        jobUrl: job.job_apply_link || '',
        notes: `Imported from JSearch. Source: ${job.job_publisher}`,
      });
      Alert.alert('Success', 'Job added to your tracker!');
    } catch (error) {
      Alert.alert('Error', 'Failed to save job.');
    }
  };

  const renderJob = ({ item }) => (
    <View style={styles.jobCard}>
      <View style={styles.jobInfo}>
        <Text style={styles.jobTitle}>{item.job_title}</Text>
        <Text style={styles.companyName}>{item.employer_name}</Text>
        <View style={styles.metaRow}>
          <MapPin size={14} color="#717182" />
          <Text style={styles.metaText}>{item.job_city || 'Remote'}</Text>
          <Briefcase size={14} color="#717182" style={{ marginLeft: 10 }} />
          <Text style={styles.metaText}>{item.job_employment_type}</Text>
        </View>
      </View>
      <TouchableOpacity style={styles.addButton} onPress={() => saveJob(item)}>
        <Plus color="#FFF" size={20} />
      </TouchableOpacity>
    </View>
  );

  return (
    <View style={styles.container}>
      <View style={styles.searchBox}>
        <TextInput 
          style={styles.input}
          placeholder="Job title, keywords..."
          value={query}
          onChangeText={setQuery}
        />
        <TextInput 
          style={styles.input}
          placeholder="Location (optional)"
          value={location}
          onChangeText={setLocation}
        />
        <TouchableOpacity style={styles.searchButton} onPress={handleSearch}>
          <Search color="#FFF" size={20} />
          <Text style={styles.searchButtonText}>Search Jobs</Text>
        </TouchableOpacity>
      </View>

      {loading ? (
        <ActivityIndicator size="large" color="#030213" style={{ marginTop: 20 }} />
      ) : (
        <FlatList 
          data={jobs}
          keyExtractor={(item) => item.job_id}
          renderItem={renderJob}
          contentContainerStyle={styles.list}
          ListEmptyComponent={
            <Text style={styles.emptyText}>Search for jobs to get started</Text>
          }
        />
      )}
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#FFF' },
  searchBox: { padding: 20, borderBottomWidth: 1, borderBottomColor: '#ECECF0' },
  input: { 
    backgroundColor: '#F3F3F5', 
    padding: 12, 
    borderRadius: 8, 
    marginBottom: 10,
    fontSize: 16
  },
  searchButton: { 
    backgroundColor: '#030213', 
    padding: 15, 
    borderRadius: 8, 
    flexDirection: 'row', 
    justifyContent: 'center', 
    alignItems: 'center' 
  },
  searchButtonText: { color: '#FFF', fontWeight: 'bold', marginLeft: 10 },
  list: { padding: 20 },
  jobCard: { 
    flexDirection: 'row', 
    padding: 15, 
    borderWidth: 1, 
    borderColor: '#ECECF0', 
    borderRadius: 12, 
    marginBottom: 15,
    alignItems: 'center'
  },
  jobInfo: { flex: 1 },
  jobTitle: { fontSize: 18, fontWeight: 'bold', color: '#0A0A0A' },
  companyName: { fontSize: 16, color: '#717182', marginVertical: 4 },
  metaRow: { flexDirection: 'row', alignItems: 'center' },
  metaText: { fontSize: 14, color: '#717182', marginLeft: 4 },
  addButton: { 
    backgroundColor: '#030213', 
    width: 40, 
    height: 40, 
    borderRadius: 20, 
    justifyContent: 'center', 
    alignItems: 'center',
    marginLeft: 10
  },
  emptyText: { textAlign: 'center', marginTop: 50, color: '#717182' }
});
