import React, { useState, useEffect } from 'react';
import { View, Text, ScrollView, StyleSheet, TouchableOpacity, Dimensions } from 'react-native';
import { db, auth } from '../config/firebase';
import { collection, query, where, onSnapshot, orderBy, limit } from 'firebase/firestore';
import { Briefcase, Building2, TrendingUp, CheckCircle, XCircle, Clock, Plus, LogOut } from 'lucide-react-native';
import { signOut } from 'firebase/auth';

const { width } = Dimensions.get('window');

export default function DashboardScreen({ navigation }) {
  const [recentApps, setRecentApps] = useState([]);
  const [stats, setStats] = useState({
    total: 0,
    applied: 0,
    interview: 0,
    offer: 0,
    rejected: 0,
    responseRate: 0,
    successRate: 0
  });

  useEffect(() => {
    const q = query(
      collection(db, 'applications'),
      where('userId', '==', auth.currentUser.uid),
      orderBy('appliedDate', 'desc')
    );

    const unsubscribe = onSnapshot(q, (snapshot) => {
      const docs = [];
      let counts = { Applied: 0, Interview: 0, Offer: 0, Rejected: 0 };
      
      snapshot.forEach((doc) => {
        const data = doc.data();
        docs.push({ id: doc.id, ...data });
        if (counts[data.status] !== undefined) counts[data.status]++;
      });
      
      setRecentApps(docs.slice(0, 5));
      
      const total = docs.length;
      const totalResponses = counts.Interview + counts.Offer + counts.Rejected;
      
      setStats({
        total,
        applied: counts.Applied,
        interview: counts.Interview,
        offer: counts.Offer,
        rejected: counts.Rejected,
        responseRate: total > 0 ? Math.round((totalResponses / total) * 100) : 0,
        successRate: totalResponses > 0 ? Math.round(((counts.Interview + counts.Offer) / totalResponses) * 100) : 0
      });
    });

    return unsubscribe;
  }, []);

  const handleLogout = () => {
    signOut(auth);
  };

  const StatCard = ({ label, value, color, icon: Icon, sublabel }) => (
    <View style={styles.statCard}>
      <View style={[styles.statIcon, { backgroundColor: color + '15' }]}>
        <Icon size={20} color={color} />
      </View>
      <View>
        <Text style={styles.statValue}>{value}</Text>
        <Text style={styles.statLabel}>{label}</Text>
        {sublabel && <Text style={styles.statSublabel}>{sublabel}</Text>}
      </View>
    </View>
  );

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <View style={styles.header}>
        <View>
          <Text style={styles.greeting}>Hello, {auth.currentUser?.displayName || 'User'}</Text>
          <Text style={styles.subtitle}>Here's your application overview</Text>
        </View>
        <TouchableOpacity onPress={handleLogout} style={styles.logoutBtn}>
          <LogOut size={20} color="#717182" />
        </TouchableOpacity>
      </View>

      <View style={styles.statsGrid}>
        <StatCard label="Total" value={stats.total} color="#030213" icon={Briefcase} />
        <StatCard label="Applied" value={stats.applied} color="#EA580C" icon={Clock} />
        <StatCard label="Interview" value={stats.interview} color="#16A34A" icon={TrendingUp} />
        <StatCard label="Offer" value={stats.offer} color="#059669" icon={CheckCircle} />
        <StatCard label="Rejected" value={stats.rejected} color="#DC2626" icon={XCircle} />
        <StatCard label="Success Rate" value={`${stats.successRate}%`} color="#9333EA" icon={TrendingUp} sublabel="of responses" />
      </View>

      <View style={styles.sectionHeader}>
        <Text style={styles.sectionTitle}>Recent Activity</Text>
        <TouchableOpacity onPress={() => navigation.navigate('MyJobs')}>
          <Text style={styles.viewAll}>View All</Text>
        </TouchableOpacity>
      </View>

      {recentApps.length === 0 ? (
        <View style={styles.emptyState}>
          <Text style={styles.emptyText}>No applications yet. Start tracking today!</Text>
        </View>
      ) : (
        recentApps.map((app) => (
          <TouchableOpacity 
            key={app.id} 
            style={styles.recentItem}
            onPress={() => navigation.navigate('ApplicationForm', { id: app.id })}
          >
            <View style={styles.recentInfo}>
              <Text style={styles.recentPosition}>{app.position}</Text>
              <Text style={styles.recentCompany}>{app.company}</Text>
            </View>
            <View style={[styles.badge, styles[`badge${app.status}`]]}>
              <Text style={styles.badgeText}>{app.status}</Text>
            </View>
          </TouchableOpacity>
        ))
      )}

      <TouchableOpacity 
        style={styles.fab} 
        onPress={() => navigation.navigate('ApplicationForm')}
      >
        <Plus color="#FFF" size={24} />
        <Text style={styles.fabText}>Add New</Text>
      </TouchableOpacity>
    </ScrollView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#FFF' },
  content: { padding: 20, paddingBottom: 100 },
  header: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 24 },
  greeting: { fontSize: 22, fontWeight: 'bold', color: '#030213' },
  subtitle: { fontSize: 14, color: '#717182', marginTop: 4 },
  logoutBtn: { padding: 8, backgroundColor: '#F3F3F5', borderRadius: 8 },
  statsGrid: { flexDirection: 'row', flexWrap: 'wrap', justifyContent: 'space-between' },
  statCard: { 
    width: (width - 52) / 2, 
    backgroundColor: '#FFF', 
    padding: 16, 
    borderRadius: 16, 
    marginBottom: 12,
    borderWidth: 1,
    borderColor: '#ECECF0',
    flexDirection: 'row',
    alignItems: 'center'
  },
  statIcon: { width: 40, height: 40, borderRadius: 10, justifyContent: 'center', alignItems: 'center', marginRight: 12 },
  statValue: { fontSize: 18, fontWeight: 'bold', color: '#030213' },
  statLabel: { fontSize: 12, color: '#717182' },
  statSublabel: { fontSize: 10, color: '#A1A1AA' },
  sectionHeader: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginTop: 24, marginBottom: 16 },
  sectionTitle: { fontSize: 18, fontWeight: 'bold', color: '#030213' },
  viewAll: { fontSize: 14, color: '#030213', fontWeight: '600' },
  recentItem: { 
    flexDirection: 'row', 
    justifyContent: 'space-between', 
    alignItems: 'center', 
    padding: 16, 
    backgroundColor: '#F9FAFB', 
    borderRadius: 12, 
    marginBottom: 12,
    borderWidth: 1,
    borderColor: '#ECECF0'
  },
  recentPosition: { fontSize: 16, fontWeight: '600', color: '#030213' },
  recentCompany: { fontSize: 14, color: '#717182', marginTop: 2 },
  badge: { paddingHorizontal: 8, paddingVertical: 4, borderRadius: 6 },
  badgeApplied: { backgroundColor: '#FFF7ED' },
  badgeInterview: { backgroundColor: '#F0FDF4' },
  badgeOffer: { backgroundColor: '#ECFDF5' },
  badgeRejected: { backgroundColor: '#FEF2F2' },
  badgeText: { fontSize: 11, fontWeight: '600' },
  emptyState: { padding: 40, alignItems: 'center', backgroundColor: '#F9FAFB', borderRadius: 12 },
  emptyText: { color: '#717182', textAlign: 'center' },
  fab: { 
    position: 'absolute', 
    bottom: 20, 
    right: 0, 
    backgroundColor: '#030213', 
    flexDirection: 'row', 
    alignItems: 'center', 
    paddingHorizontal: 20, 
    paddingVertical: 12, 
    borderRadius: 30,
    shadowColor: '#000',
    shadowOffset: { width: 0, height: 4 },
    shadowOpacity: 0.2,
    shadowRadius: 8,
    elevation: 5
  },
  fabText: { color: '#FFF', fontWeight: 'bold', marginLeft: 8 }
});
