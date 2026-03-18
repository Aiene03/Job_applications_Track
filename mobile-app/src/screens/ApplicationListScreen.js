import React, { useState, useEffect } from 'react';
import { View, Text, FlatList, StyleSheet, TextInput, TouchableOpacity, Alert } from 'react-native';
import { db, auth } from '../config/firebase';
import { collection, query, where, onSnapshot, orderBy, deleteDoc, doc } from 'firebase/firestore';
import { Search, Filter, Trash2, Edit3, MapPin, Building2 } from 'lucide-react-native';

export default function ApplicationListScreen({ navigation }) {
  const [applications, setApplications] = useState([]);
  const [filteredApps, setFilteredApps] = useState([]);
  const [search, setSearch] = useState('');
  const [statusFilter, setStatusFilter] = useState('All');
  const [loading, setLoading] = useState(true);

  const statuses = ['All', 'Applied', 'Interview', 'Offer', 'Rejected'];

  useEffect(() => {
    const q = query(
      collection(db, 'applications'),
      where('userId', '==', auth.currentUser.uid),
      orderBy('appliedDate', 'desc')
    );

    const unsubscribe = onSnapshot(q, (snapshot) => {
      const docs = [];
      snapshot.forEach((doc) => {
        docs.push({ id: doc.id, ...doc.data() });
      });
      setApplications(docs);
      setFilteredApps(docs);
      setLoading(false);
    });

    return unsubscribe;
  }, []);

  useEffect(() => {
    let result = applications;
    if (search) {
      result = result.filter(app => 
        app.company.toLowerCase().includes(search.toLowerCase()) ||
        app.position.toLowerCase().includes(search.toLowerCase())
      );
    }
    if (statusFilter !== 'All') {
      result = result.filter(app => app.status === statusFilter);
    }
    setFilteredApps(result);
  }, [search, statusFilter, applications]);

  const handleDelete = (id) => {
    Alert.alert(
      'Delete Application',
      'Are you sure you want to delete this application?',
      [
        { text: 'Cancel', style: 'cancel' },
        { 
          text: 'Delete', 
          style: 'destructive',
          onPress: async () => {
            try {
              await deleteDoc(doc(db, 'applications', id));
            } catch (error) {
              Alert.alert('Error', 'Failed to delete application');
            }
          }
        }
      ]
    );
  };

  const renderItem = ({ item }) => (
    <View style={styles.card}>
      <View style={styles.cardHeader}>
        <View style={styles.headerInfo}>
          <Text style={styles.position}>{item.position}</Text>
          <View style={[styles.badge, styles[`badge${item.status}`]]}>
            <Text style={styles.badgeText}>{item.status}</Text>
          </View>
        </View>
        <View style={styles.actions}>
          <TouchableOpacity 
            onPress={() => navigation.navigate('ApplicationForm', { id: item.id })}
            style={styles.actionBtn}
          >
            <Edit3 size={18} color="#717182" />
          </TouchableOpacity>
          <TouchableOpacity 
            onPress={() => handleDelete(item.id)}
            style={styles.actionBtn}
          >
            <Trash2 size={18} color="#DC2626" />
          </TouchableOpacity>
        </View>
      </View>
      
      <View style={styles.row}>
        <Building2 size={16} color="#717182" />
        <Text style={styles.company}>{item.company}</Text>
      </View>
      
      <View style={styles.row}>
        <MapPin size={16} color="#717182" />
        <Text style={styles.location}>{item.location}</Text>
      </View>

      <Text style={styles.date}>
        Applied: {item.appliedDate?.toDate ? item.appliedDate.toDate().toLocaleDateString() : item.appliedDate}
      </Text>
    </View>
  );

  return (
    <View style={styles.container}>
      <View style={styles.searchContainer}>
        <View style={styles.searchBar}>
          <Search size={20} color="#717182" />
          <TextInput
            style={styles.searchInput}
            placeholder="Search company or position..."
            value={search}
            onChangeText={setSearch}
          />
        </View>
        <View style={styles.filterScroll}>
          <FlatList
            horizontal
            showsHorizontalScrollIndicator={false}
            data={statuses}
            keyExtractor={item => item}
            renderItem={({ item }) => (
              <TouchableOpacity
                onPress={() => setStatusFilter(item)}
                style={[
                  styles.filterTab,
                  statusFilter === item && styles.filterTabActive
                ]}
              >
                <Text style={[
                  styles.filterTabText,
                  statusFilter === item && styles.filterTabTextActive
                ]}>{item}</Text>
              </TouchableOpacity>
            )}
          />
        </View>
      </View>

      <FlatList
        data={filteredApps}
        keyExtractor={item => item.id}
        renderItem={renderItem}
        contentContainerStyle={styles.list}
        ListEmptyComponent={
          <Text style={styles.emptyText}>No applications found</Text>
        }
      />
    </View>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#FFF' },
  searchContainer: { padding: 16, borderBottomWidth: 1, borderBottomColor: '#ECECF0' },
  searchBar: { 
    flexDirection: 'row', 
    alignItems: 'center', 
    backgroundColor: '#F3F3F5', 
    padding: 10, 
    borderRadius: 8,
    marginBottom: 12
  },
  searchInput: { flex: 1, marginLeft: 10, fontSize: 16 },
  filterScroll: { flexDirection: 'row' },
  filterTab: { 
    paddingHorizontal: 16, 
    paddingVertical: 8, 
    borderRadius: 20, 
    marginRight: 8,
    backgroundColor: '#F3F3F5'
  },
  filterTabActive: { backgroundColor: '#030213' },
  filterTabText: { color: '#717182', fontWeight: '500' },
  filterTabTextActive: { color: '#FFF' },
  list: { padding: 16 },
  card: { 
    padding: 16, 
    borderWidth: 1, 
    borderColor: '#ECECF0', 
    borderRadius: 12, 
    marginBottom: 16,
    backgroundColor: '#FFF'
  },
  cardHeader: { flexDirection: 'row', justifyContent: 'space-between', marginBottom: 12 },
  headerInfo: { flex: 1 },
  position: { fontSize: 18, fontWeight: 'bold', color: '#0A0A0A', marginBottom: 4 },
  actions: { flexDirection: 'row' },
  actionBtn: { marginLeft: 12, padding: 4 },
  company: { fontSize: 16, color: '#0A0A0A', marginLeft: 8 },
  location: { fontSize: 14, color: '#717182', marginLeft: 8 },
  row: { flexDirection: 'row', alignItems: 'center', marginTop: 6 },
  date: { fontSize: 12, color: '#717182', marginTop: 12, borderTopWidth: 1, borderTopColor: '#F3F3F5', paddingTop: 8 },
  badge: { 
    alignSelf: 'flex-start',
    paddingHorizontal: 8, 
    paddingVertical: 2, 
    borderRadius: 4,
    marginTop: 4
  },
  badgeApplied: { backgroundColor: '#FFF7ED' },
  badgeInterview: { backgroundColor: '#F0FDF4' },
  badgeOffer: { backgroundColor: '#ECFDF5' },
  badgeRejected: { backgroundColor: '#FEF2F2' },
  badgeText: { fontSize: 12, fontWeight: '600' },
  emptyText: { textAlign: 'center', marginTop: 40, color: '#717182' }
});
