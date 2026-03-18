import React, { useState, useEffect } from 'react';
import { View, Text, TextInput, TouchableOpacity, StyleSheet, ScrollView, Alert, KeyboardAvoidingView, Platform } from 'react-native';
import { db, auth } from '../config/firebase';
import { collection, addDoc, updateDoc, doc, getDoc, serverTimestamp } from 'firebase/firestore';
import { Calendar, Building2, Briefcase, DollarSign, MapPin, Tag, FileText, Mail, Link } from 'lucide-react-native';

export default function ApplicationFormScreen({ navigation, route }) {
  const { id } = route.params || {};
  const isEdit = !!id;

  const [form, setForm] = useState({
    company: '',
    position: '',
    status: 'Applied',
    appliedDate: new Date().toISOString().split('T')[0],
    interviewDate: '',
    salary: '',
    location: '',
    tags: [],
    notes: '',
    contactEmail: '',
    jobUrl: ''
  });

  const [loading, setLoading] = useState(false);

  useEffect(() => {
    if (isEdit) {
      loadApplication();
    }
  }, [id]);

  const loadApplication = async () => {
    try {
      const docRef = doc(db, 'applications', id);
      const docSnap = await getDoc(docRef);
      if (docSnap.exists()) {
        const data = docSnap.data();
        setForm({
          ...data,
          appliedDate: data.appliedDate?.toDate ? data.appliedDate.toDate().toISOString().split('T')[0] : data.appliedDate || '',
          interviewDate: data.interviewDate?.toDate ? data.interviewDate.toDate().toISOString().split('T')[0] : data.interviewDate || ''
        });
      }
    } catch (error) {
      Alert.alert('Error', 'Failed to load application data');
    }
  };

  const handleSave = async () => {
    if (!form.company || !form.position) {
      Alert.alert('Error', 'Company and Position are required');
      return;
    }

    setLoading(true);
    try {
      const data = {
        ...form,
        userId: auth.currentUser.uid,
        updatedAt: serverTimestamp()
      };

      if (isEdit) {
        await updateDoc(doc(db, 'applications', id), data);
        Alert.alert('Success', 'Application updated successfully');
      } else {
        data.createdAt = serverTimestamp();
        await addDoc(collection(db, 'applications'), data);
        Alert.alert('Success', 'Application added successfully');
      }
      navigation.goBack();
    } catch (error) {
      Alert.alert('Error', 'Failed to save application');
    } finally {
      setLoading(false);
    }
  };

  const renderInput = (label, key, placeholder, icon: React.ReactNode, props = {}) => (
    <View style={styles.inputGroup}>
      <Text style={styles.label}>{label}</Text>
      <View style={styles.inputWrapper}>
        <View style={styles.iconContainer}>{icon}</View>
        <TextInput
          style={styles.input}
          placeholder={placeholder}
          value={form[key]}
          onChangeText={(val) => setForm({ ...form, [key]: val })}
          {...props}
        />
      </View>
    </View>
  );

  const statuses = ['Applied', 'Interview', 'Offer', 'Rejected'];

  return (
    <KeyboardAvoidingView 
      behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
      style={styles.container}
    >
      <ScrollView contentContainerStyle={styles.scrollContent}>
        <Text style={styles.screenTitle}>{isEdit ? 'Edit Application' : 'New Application'}</Text>
        
        {renderInput('Company Name *', 'company', 'e.g. Google', <Building2 size={20} color="#717182" />)}
        {renderInput('Position *', 'position', 'e.g. Frontend Developer', <Briefcase size={20} color="#717182" />)}
        
        <View style={styles.inputGroup}>
          <Text style={styles.label}>Status</Text>
          <View style={styles.statusRow}>
            {statuses.map((s) => (
              <TouchableOpacity
                key={s}
                onPress={() => setForm({ ...form, status: s })}
                style={[
                  styles.statusBtn,
                  form.status === s && styles[`statusBtn${s}`]
                ]}
              >
                <Text style={[
                  styles.statusBtnText,
                  form.status === s && styles.statusBtnTextActive
                ]}>{s}</Text>
              </TouchableOpacity>
            ))}
          </View>
        </View>

        {renderInput('Applied Date', 'appliedDate', 'YYYY-MM-DD', <Calendar size={20} color="#717182" />)}
        {renderInput('Interview Date', 'interviewDate', 'YYYY-MM-DD (Optional)', <Calendar size={20} color="#717182" />)}
        {renderInput('Salary Range', 'salary', 'e.g. $100k - $120k', <DollarSign size={20} color="#717182" />)}
        {renderInput('Location', 'location', 'e.g. Remote / New York', <MapPin size={20} color="#717182" />)}
        {renderInput('Contact Email', 'contactEmail', 'e.g. recruiter@company.com', <Mail size={20} color="#717182" />, { keyboardType: 'email-address', autoCapitalize: 'none' })}
        {renderInput('Job URL', 'jobUrl', 'https://...', <Link size={20} color="#717182" />, { keyboardType: 'url', autoCapitalize: 'none' })}

        <View style={styles.inputGroup}>
          <Text style={styles.label}>Notes</Text>
          <View style={[styles.inputWrapper, styles.textAreaWrapper]}>
            <View style={[styles.iconContainer, { alignSelf: 'flex-start', marginTop: 12 }]}>
              <FileText size={20} color="#717182" />
            </View>
            <TextInput
              style={[styles.input, styles.textArea]}
              placeholder="Any extra details..."
              value={form.notes}
              onChangeText={(val) => setForm({ ...form, notes: val })}
              multiline
              numberOfLines={4}
            />
          </View>
        </View>

        <TouchableOpacity 
          style={[styles.saveBtn, loading && styles.saveBtnDisabled]} 
          onPress={handleSave}
          disabled={loading}
        >
          <Text style={styles.saveBtnText}>{loading ? 'Saving...' : 'Save Application'}</Text>
        </TouchableOpacity>
      </ScrollView>
    </KeyboardAvoidingView>
  );
}

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: '#FFF' },
  scrollContent: { padding: 24 },
  screenTitle: { fontSize: 24, fontWeight: 'bold', color: '#030213', marginBottom: 24 },
  inputGroup: { marginBottom: 20 },
  label: { fontSize: 14, fontWeight: '600', color: '#030213', marginBottom: 8 },
  inputWrapper: { 
    flexDirection: 'row', 
    alignItems: 'center', 
    backgroundColor: '#F3F3F5', 
    borderRadius: 8,
    borderWidth: 1,
    borderColor: '#ECECF0'
  },
  iconContainer: { padding: 12, borderRightWidth: 1, borderRightColor: '#ECECF0' },
  input: { flex: 1, padding: 12, fontSize: 16, color: '#030213' },
  statusRow: { flexDirection: 'row', justifyContent: 'space-between' },
  statusBtn: { 
    flex: 1, 
    paddingVertical: 10, 
    alignItems: 'center', 
    borderRadius: 8, 
    backgroundColor: '#F3F3F5',
    marginHorizontal: 2,
    borderWidth: 1,
    borderColor: '#ECECF0'
  },
  statusBtnApplied: { backgroundColor: '#FFF7ED', borderColor: '#EA580C' },
  statusBtnInterview: { backgroundColor: '#F0FDF4', borderColor: '#16A34A' },
  statusBtnOffer: { backgroundColor: '#ECFDF5', borderColor: '#059669' },
  statusBtnRejected: { backgroundColor: '#FEF2F2', borderColor: '#DC2626' },
  statusBtnText: { fontSize: 12, fontWeight: '600', color: '#717182' },
  statusBtnTextActive: { color: '#030213' },
  textAreaWrapper: { minHeight: 120 },
  textArea: { textAlignVertical: 'top' },
  saveBtn: { 
    backgroundColor: '#030213', 
    padding: 16, 
    borderRadius: 8, 
    alignItems: 'center', 
    marginTop: 20,
    marginBottom: 40
  },
  saveBtnDisabled: { opacity: 0.7 },
  saveBtnText: { color: '#FFF', fontWeight: 'bold', fontSize: 16 }
});
